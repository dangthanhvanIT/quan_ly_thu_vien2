<?php
namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReaderController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('readers')
            ->leftJoin('class', 'readers.classID', '=', 'class.classID')
            ->select('readers.*', 'class.className');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('readers.FullName', 'like', "%$s%")
                    ->orWhere('readers.Email', 'like', "%$s%");
            });
        }

        if ($request->filled('status')) {
            $query->where('readers.Status', $request->status);
        }

        $readers = $query->orderByDesc('readers.ReadID')->paginate(15)->withQueryString();
        return view('librarian.readers.index', compact('readers'));
    }

    public function show($id)
    {
        $reader = DB::table('readers')->where('ReadID', $id)->first();
        if (!$reader) abort(404);

        $borrows = DB::table('borrowings')
            ->leftJoin('borrowdetail', 'borrowings.borrowingsID', '=', 'borrowdetail.borrowingsID')
            ->leftJoin('book_copy', 'borrowdetail.CopyID', '=', 'book_copy.CopyID')
            ->leftJoin('book', 'book_copy.Book_ID', '=', 'book.Book_ID')
            ->where('borrowings.ReadID', $id)
            ->select('borrowings.*', 'book.Title', 'book_copy.CopyCode')
            ->orderByDesc('borrowings.borrowDate')
            ->get();

        return view('librarian.readers.show', compact('reader', 'borrows'));
    }

    public function edit($id)
    {
        $reader = DB::table('readers')->where('ReadID', $id)->first();

        $majors = DB::table('major')->get();
        $classes = DB::table('class')->get();

        if (!$reader) abort(404);

        return view(
            'librarian.readers.edit',
            compact('reader', 'majors', 'classes')
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'FullName' => 'required|string|max:255',
            'Email'    => 'required|email|max:255',
            'Phone'    => 'nullable|string|max:20',

        ]);

        $data = [
            'FullName'    => $request->FullName,
            'Email'       => $request->Email,
            'Phone'       => $request->Phone,
            'gender'      => $request->gender,
            'DateOfBirth' => $request->DateOfBirth,
            'Status'      => $request->Status,
            'Address'     => $request->Address,
            'hometown'    => $request->hometown,
            'MajorID'     => $request->MajorID,
            'classID'     => $request->classID,
        ];
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('readers', 'public');
        }

        DB::table('readers')->where('ReadID', $id)->update($data);

        return redirect()->route('librarian.readers.index')
            ->with('success', 'Cập nhật thông tin độc giả thành công!');
    }

    public function toggleStatus($id)
    {
        $reader = DB::table('readers')->where('ReadID', $id)->first();
        if (!$reader) abort(404);

        $newStatus = ($reader->Status === 'Hoạt động') ? 'Khóa' : 'Hoạt động';
        DB::table('readers')->where('ReadID', $id)->update(['Status' => $newStatus]);

        $msg = $newStatus === 'Hoạt động' ? 'Đã kích hoạt tài khoản!' : 'Đã khóa tài khoản!';
        return redirect()->back()->with('success', $msg);
    }

    public function destroy($id)
    {
        $isStillBorrowing = DB::table('borrowings')
            ->where('ReadID', $id)
            ->where('Status', 'Đang mượn')
            ->exists();

        if ($isStillBorrowing) {
            return redirect()->back()
                ->with('error', 'Không thể xóa! Độc giả này vẫn đang mượn sách.');
        }

        $borrowingIds = DB::table('borrowings')
            ->where('ReadID', $id)
            ->pluck('borrowingsID');

        DB::table('borrowdetail')->whereIn('borrowingsID', $borrowingIds)->delete();
        DB::table('borrowings')->where('ReadID', $id)->delete();
        DB::table('readers')->where('ReadID', $id)->delete();

        return redirect()->route('librarian.readers.index')
            ->with('success', 'Đã xóa độc giả thành công!');
    }
}
