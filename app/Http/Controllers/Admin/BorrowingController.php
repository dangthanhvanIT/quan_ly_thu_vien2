<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = DB::table('borrowings')
            ->leftJoin('readers',     'borrowings.ReadID',      '=', 'readers.ReadID')
            ->leftJoin('librarian',   'borrowings.LibrarianID', '=', 'librarian.LibrarianID')
            ->leftJoin('borrowdetail','borrowings.borrowingsID','=', 'borrowdetail.borrowingsID')
            ->leftJoin('book_copy',   'borrowdetail.CopyID',   '=', 'book_copy.CopyID')
            ->leftJoin('book',        'book_copy.Book_ID',      '=', 'book.Book_ID')
            ->select(
                'borrowings.*',
                'readers.FullName  as ReaderName',
                'readers.Phone     as ReaderPhone',
                'readers.Email     as ReaderEmail',
                'readers.Status    as ReaderStatus',
                'librarian.FullName as LibrarianName',
                'book.Title        as BookTitle',
                'book.Book_ID',
                'book_copy.CopyCode',
                'borrowdetail.LoanDetailID'
            )
            ->orderBy('borrowings.borrowingsID', 'desc')
            ->paginate(10);

        return view('admin.borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $readers    = DB::table('readers')->get();
        $librarians = DB::table('librarian')->get();
        $copies     = DB::table('book_copy')
            ->join('book', 'book_copy.Book_ID', '=', 'book.Book_ID')
            ->where('book_copy.Status', 'Còn sách')
            ->select('book_copy.*', 'book.Title')
            ->get();

        return view('admin.borrowings.create', compact('readers', 'librarians', 'copies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ReadID'      => 'required',
            'LibrarianID' => 'nullable',
            'CopyID'      => 'required',
            'DueDate'     => 'required|date|after:today',
        ], [
            'ReadID.required'  => 'Vui lòng chọn độc giả.',
            'CopyID.required'  => 'Vui lòng chọn bản sao sách.',
            'DueDate.required' => 'Vui lòng chọn hạn trả.',
            'DueDate.after'    => 'Hạn trả phải sau hôm nay.',
        ]);

        $copy = DB::table('book_copy')
            ->where('CopyID', $request->CopyID)
            ->where('Status', 'Còn sách')
            ->first();

        if (!$copy) {
            return back()->with('error', 'Bản sao này đã được mượn, vui lòng chọn bản sao khác!');
        }

        $borrowingsID = DB::table('borrowings')->insertGetId([
            'borrowDate'  => now(),
            'DueDate'     => $request->DueDate,
            'ReturnDate'  => null,
            'Status'      => 'Đang mượn',
            'ReadID'      => $request->ReadID,
            'LibrarianID' => $request->LibrarianID ?? null,
        ]);

        $bookId = DB::table('book_copy')->where('CopyID', $request->CopyID)->value('Book_ID');

        DB::table('borrowdetail')->insert([
            'borrowingsID'        => $borrowingsID,
            'Book_ID'             => $bookId,
            'CopyID'              => $request->CopyID,
            'BookConditionBefore' => $request->BookConditionBefore ?? 'Tốt',
            'BookConditionAfter'  => null,
        ]);

        DB::table('book_copy')->where('CopyID', $request->CopyID)->update(['Status' => 'Đang mượn']);

        $available = DB::table('book_copy')
            ->where('Book_ID', $bookId)
            ->where('Status', 'Còn sách')
            ->count();
        DB::table('book')->where('Book_ID', $bookId)->update(['QuantityAvailable' => $available]);

        return redirect()->route('admin.borrowings.index')->with('success', 'Thêm phiếu mượn thành công!');
    }

    // ✅ DUYỆT PHIẾU MƯỢN
    public function approve($id)
    {
        $borrowing = DB::table('borrowings')->where('borrowingsID', $id)->first();

        if (!$borrowing || $borrowing->Status !== 'Chờ duyệt') {
            return back()->with('error', 'Phiếu mượn không hợp lệ hoặc đã được xử lý!');
        }

        DB::table('borrowings')->where('borrowingsID', $id)->update([
            'Status' => 'Đang mượn',
        ]);

        return back()->with('success', 'Đã duyệt phiếu mượn thành công!');
    }

    // ✅ TỪ CHỐI PHIẾU MƯỢN
    public function reject($id)
    {
        $borrowing = DB::table('borrowings')->where('borrowingsID', $id)->first();

        if (!$borrowing || $borrowing->Status !== 'Chờ duyệt') {
            return back()->with('error', 'Phiếu mượn không hợp lệ hoặc đã được xử lý!');
        }

        // Hoàn trả trạng thái sách
        $detail = DB::table('borrowdetail')->where('borrowingsID', $id)->first();
        if ($detail && $detail->CopyID) {
            DB::table('book_copy')
                ->where('CopyID', $detail->CopyID)
                ->update(['Status' => 'Còn sách']);

            $bookId    = DB::table('book_copy')->where('CopyID', $detail->CopyID)->value('Book_ID');
            $available = DB::table('book_copy')
                ->where('Book_ID', $bookId)
                ->where('Status', 'Còn sách')
                ->count();
            DB::table('book')->where('Book_ID', $bookId)->update(['QuantityAvailable' => $available]);
        }

        DB::table('borrowings')->where('borrowingsID', $id)->update([
            'Status' => 'Từ chối',
        ]);

        return back()->with('success', 'Đã từ chối phiếu mượn!');
    }

    // ✅ XÁC NHẬN TRẢ SÁCH
    public function returned($id)
    {
        $borrowing = DB::table('borrowings')->where('borrowingsID', $id)->first();

        if (!$borrowing || $borrowing->Status !== 'Đang mượn') {
            return back()->with('error', 'Phiếu mượn không hợp lệ hoặc chưa được duyệt!');
        }

        $detail = DB::table('borrowdetail')->where('borrowingsID', $id)->first();
        if ($detail && $detail->CopyID) {
            DB::table('book_copy')
                ->where('CopyID', $detail->CopyID)
                ->update(['Status' => 'Còn sách']);

            $bookId    = DB::table('book_copy')->where('CopyID', $detail->CopyID)->value('Book_ID');
            $available = DB::table('book_copy')
                ->where('Book_ID', $bookId)
                ->where('Status', 'Còn sách')
                ->count();
            DB::table('book')->where('Book_ID', $bookId)->update(['QuantityAvailable' => $available]);
        }

        DB::table('borrowings')->where('borrowingsID', $id)->update([
            'Status'     => 'Đã trả',
            'ReturnDate' => now(),
        ]);

        return back()->with('success', 'Đã xác nhận trả sách thành công!');
    }

    public function edit($id)
    {
        $borrowing = DB::table('borrowings')
            ->leftJoin('readers',   'borrowings.ReadID',      '=', 'readers.ReadID')
            ->leftJoin('librarian', 'borrowings.LibrarianID', '=', 'librarian.LibrarianID')
            ->where('borrowings.borrowingsID', $id)
            ->select('borrowings.*', 'readers.FullName as ReaderName', 'librarian.FullName as LibrarianName')
            ->first();

        $detail = DB::table('borrowdetail')
            ->leftJoin('book_copy', 'borrowdetail.CopyID', '=', 'book_copy.CopyID')
            ->leftJoin('book',      'book_copy.Book_ID',   '=', 'book.Book_ID')
            ->where('borrowdetail.borrowingsID', $id)
            ->select('borrowdetail.*', 'book.Title', 'book_copy.CopyCode')
            ->first();

        $readers    = DB::table('readers')->get();
        $librarians = DB::table('librarian')->get();

        return view('admin.borrowings.edit', compact('borrowing', 'detail', 'readers', 'librarians'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Status'  => 'required',
            'DueDate' => 'required|date',
        ]);

        $data = [
            'DueDate'     => $request->DueDate,
            'Status'      => $request->Status,
            'LibrarianID' => $request->LibrarianID,
        ];

        if ($request->Status === 'Đã trả') {
            $data['ReturnDate'] = now();
            $detail = DB::table('borrowdetail')->where('borrowingsID', $id)->first();
            if ($detail && $detail->CopyID) {
                DB::table('borrowdetail')->where('borrowingsID', $id)->update([
                    'BookConditionAfter' => $request->BookConditionAfter ?? 'Tốt',
                ]);
                DB::table('book_copy')->where('CopyID', $detail->CopyID)->update([
                    'Status'         => 'Còn sách',
                    'book_condition' => $request->BookConditionAfter ?? 'Tốt',
                ]);
                $bookId    = DB::table('book_copy')->where('CopyID', $detail->CopyID)->value('Book_ID');
                $available = DB::table('book_copy')
                    ->where('Book_ID', $bookId)
                    ->where('Status', 'Còn sách')
                    ->count();
                DB::table('book')->where('Book_ID', $bookId)->update(['QuantityAvailable' => $available]);
            }
        }

        DB::table('borrowings')->where('borrowingsID', $id)->update($data);
        return redirect()->route('admin.borrowings.index')->with('success', 'Cập nhật phiếu mượn thành công!');
    }

    public function destroy($id)
    {
        DB::table('borrowdetail')->where('borrowingsID', $id)->delete();
        DB::table('borrowings')->where('borrowingsID',  $id)->delete();
        return redirect()->route('admin.borrowings.index')->with('success', 'Xóa phiếu mượn thành công!');
    }

    public function show($id)
    {
        $borrowing = DB::table('borrowings')
            ->leftJoin('readers',   'borrowings.ReadID',      '=', 'readers.ReadID')
            ->leftJoin('librarian', 'borrowings.LibrarianID', '=', 'librarian.LibrarianID')
            ->where('borrowings.borrowingsID', $id)
            ->select(
                'borrowings.*',
                'readers.FullName  as ReaderName',
                'readers.Phone     as ReaderPhone',
                'readers.Email     as ReaderEmail',
                'librarian.FullName as LibrarianName'
            )
            ->first();

        $detail = DB::table('borrowdetail')
            ->leftJoin('book_copy', 'borrowdetail.CopyID', '=', 'book_copy.CopyID')
            ->leftJoin('book',      'book_copy.Book_ID',   '=', 'book.Book_ID')
            ->where('borrowdetail.borrowingsID', $id)
            ->select('borrowdetail.*', 'book.Title', 'book_copy.CopyCode')
            ->first();

        return view('admin.borrowings.show', compact('borrowing', 'detail'));
    }
}
