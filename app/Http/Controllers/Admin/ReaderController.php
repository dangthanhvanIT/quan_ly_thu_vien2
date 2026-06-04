<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReaderController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('readers')
            ->leftJoin('major', 'readers.MajorID', '=', 'major.MajorID')
            ->leftJoin('class', 'readers.classID', '=', 'class.classID')
            ->select('readers.*', 'major.MajorName', 'class.className');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('readers.FullName', 'like', '%'.$request->search.'%')
                    ->orWhere('readers.Email', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('status')) {
            $query->where('readers.account_status', $request->status);
        }

        $readers = $query->paginate(10)->withQueryString();

        return view('admin.readers.index', compact('readers'));
    }

    public function create()
    {
        $majors  = DB::table('major')->get();
        $classes = DB::table('class')->get();
        return view('admin.readers.create', compact('majors', 'classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'FullName' => 'required|max:255',
            'Phone'    => 'required|max:20',
            'Email'    => 'required|email',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('readers', 'public');
        }

        DB::table('readers')->insert([
            'FullName'    => $request->FullName,
            'DateOfBirth' => $request->DateOfBirth,
            'Status'      => $request->Status ?? 'Sinh viên',
            'Phone'       => $request->Phone,
            'Email'       => $request->Email,
            'Address'     => $request->Address,
            'gender'      => $request->gender,
            'MajorID'     => $request->MajorID,
            'classID'     => $request->classID,
            'image'       => $imagePath,
            'hometown'    => $request->hometown,
        ]);

        return redirect()->route('admin.readers.index')
            ->with('success', 'Thêm độc giả thành công!');
    }

    public function edit($id)
    {
        $reader  = DB::table('readers')->where('ReadID', $id)->first();
        $majors  = DB::table('major')->get();
        $classes = DB::table('class')->get();
        return view('admin.readers.edit', compact('reader', 'majors', 'classes'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'FullName' => 'required|max:255',
            'Phone'    => 'required|max:20',
        ]);

        $data = [
            'FullName'    => $request->FullName,
            'DateOfBirth' => $request->DateOfBirth,
            'Status'      => $request->Status,
            'Phone'       => $request->Phone,
            'Email'       => $request->Email,
            'Address'     => $request->Address,
            'gender'      => $request->gender,
            'MajorID'     => $request->MajorID,
            'classID'     => $request->classID,
            'hometown'    => $request->hometown,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('readers', 'public');
        }

        DB::table('readers')->where('ReadID', $id)->update($data);

        return redirect()->route('admin.readers.index')
            ->with('success', 'Cập nhật độc giả thành công!');
    }

    public function destroy($id)
    {
        $isStillBorrowing = DB::table('borrowings')
            ->where('ReadID', $id)
            ->where('status', 'Đang mượn')
            ->exists();

        if ($isStillBorrowing) {
            return redirect()->back()->with('error', 'Không thể xóa! Độc giả này vẫn đang mượn sách.');
        }

        $borrowingIds = DB::table('borrowings')->where('ReadID', $id)->pluck('borrowingsID');
        DB::table('borrowdetail')->whereIn('borrowingsID', $borrowingIds)->delete();
        DB::table('borrowings')->where('ReadID', $id)->delete();
        DB::table('readers')->where('ReadID', $id)->delete();

        return redirect()->back()->with('success', 'Đã xóa độc giả thành công!');
    }

    public function show($id)
    {
        $reader = DB::table('readers')
            ->leftJoin('major', 'readers.MajorID', '=', 'major.MajorID')
            ->leftJoin('class', 'readers.classID', '=', 'class.classID')
            ->select('readers.*', 'major.MajorName', 'class.className')
            ->where('readers.ReadID', $id)
            ->first();

        if (!$reader) {
            return redirect()->route('admin.readers.index')
                ->with('error', 'Không tìm thấy độc giả!');
        }

        $borrowings = DB::table('borrowings')
            ->leftJoin('borrowdetail', 'borrowings.borrowingsID', '=', 'borrowdetail.borrowingsID')
            ->leftJoin('book_copy', 'borrowdetail.CopyID', '=', 'book_copy.CopyID')
            ->leftJoin('book', 'book_copy.Book_ID', '=', 'book.Book_ID')
            ->where('borrowings.ReadID', $id)
            ->select(
                'borrowings.borrowingsID',
                'borrowings.borrowDate',
                'borrowings.DueDate',
                'borrowings.ReturnDate',
                'borrowings.Status',
                'borrowings.fine',
                'book.Title',
                'book_copy.CopyCode'
            )
            ->orderByDesc('borrowings.borrowDate')
            ->get();

        return view('admin.readers.show', compact('reader', 'borrowings'));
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
}
