<?php
namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = DB::table('borrowings')
            ->leftJoin('readers', 'borrowings.ReadID', '=', 'readers.ReadID')
            ->leftJoin('borrowdetail', 'borrowings.borrowingsID', '=', 'borrowdetail.borrowingsID')
            ->leftJoin('book_copy', 'borrowdetail.CopyID', '=', 'book_copy.CopyID')
            ->leftJoin('book', 'book_copy.Book_ID', '=', 'book.Book_ID')
            ->select(
                'borrowings.borrowingsID',
                'readers.FullName as ReaderName',
                'book.Title as BookTitle',
                'book_copy.CopyCode',
                'borrowings.borrowDate',
                'borrowings.DueDate',
                'borrowings.Status'
            )
            ->orderByRaw("CASE
            WHEN borrowings.Status = 'Chờ duyệt' THEN 1
            WHEN borrowings.Status = 'Đang mượn' THEN 2
            WHEN borrowings.Status = 'Hủy trả' THEN 3
            ELSE 4 END ASC")
            ->orderBy('borrowings.borrowDate', 'DESC')
            ->paginate(10);

        return view('librarian.borrowings.index', compact('borrowings'));
    }

    public function show($id)
    {
        $borrowing = DB::table('borrowings')
            ->leftJoin('readers', 'borrowings.ReadID', '=', 'readers.ReadID')
            ->leftJoin('librarian', 'borrowings.LibrarianID', '=', 'librarian.LibrarianID')
            ->where('borrowings.borrowingsID', $id)
            ->select('borrowings.*', 'readers.FullName as ReaderName',
                'readers.Phone as ReaderPhone', 'readers.Email as ReaderEmail',
                'librarian.FullName as LibrarianName')
            ->first();

        $detail = DB::table('borrowdetail')
            ->leftJoin('book_copy', 'borrowdetail.CopyID', '=', 'book_copy.CopyID')
            ->leftJoin('book', 'book_copy.Book_ID', '=', 'book.Book_ID')
            ->where('borrowdetail.borrowingsID', $id)
            ->select('borrowdetail.*', 'book.Title', 'book_copy.CopyCode')
            ->first();

        return view('librarian.borrowings.show', compact('borrowing', 'detail'));
    }

    public function edit($id)
    {
        $borrowing = DB::table('borrowings')
            ->leftJoin('readers', 'borrowings.ReadID', '=', 'readers.ReadID')
            ->leftJoin('librarian', 'borrowings.LibrarianID', '=', 'librarian.LibrarianID')
            ->where('borrowings.borrowingsID', $id)
            ->select(
                'borrowings.*',
                'readers.FullName as ReaderName',
                'librarian.FullName as LibrarianName'
            )
            ->first();

        $detail = DB::table('borrowdetail')
            ->leftJoin('book_copy', 'borrowdetail.CopyID', '=', 'book_copy.CopyID')
            ->leftJoin('book', 'book_copy.Book_ID', '=', 'book.Book_ID')
            ->where('borrowdetail.borrowingsID', $id)
            ->select('borrowdetail.*', 'book.Title', 'book_copy.CopyCode')
            ->first();

        $librarians = DB::table('librarian')->get();

        return view(
            'librarian.borrowings.edit',
            compact('borrowing', 'detail', 'librarians')
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'DueDate' => 'required|date',
            'Status'  => 'required',
        ]);

        $data = [
            'DueDate' => $request->DueDate,
            'Status'  => $request->Status,
        ];

        if ($request->Status === 'Đã trả') {
            $data['ReturnDate'] = now();
            $detail = DB::table('borrowdetail')->where('borrowingsID', $id)->first();
            if ($detail) {
                DB::table('borrowdetail')->where('borrowingsID', $id)->update([
                    'BookConditionAfter' => $request->BookConditionAfter ?? 'Tốt',
                ]);
                DB::table('book_copy')->where('CopyID', $detail->CopyID)
                    ->update(['Status' => 'Còn sách']);
                $this->updateQuantityAvailable($detail->CopyID);
            }
        }

        DB::table('borrowings')->where('borrowingsID', $id)->update($data);

        return redirect()->route('librarian.borrowings.index')
            ->with('success', 'Cập nhật phiếu mượn thành công!');
    }

    // ── FIX #3: Duyệt phiếu — copy 'Chờ duyệt' → 'Đang mượn' ────────────────
    public function approve($id)
    {
        $librarianId = Session::get('librarian.librarian_id');
        $detail      = DB::table('borrowdetail')->where('borrowingsID', $id)->first();

        DB::table('borrowings')->where('borrowingsID', $id)->update([
            'Status'      => 'Đang mượn',
            'LibrarianID' => $librarianId,
        ]);

        if ($detail) {
            // Chuyển copy từ 'Chờ duyệt' → 'Đang mượn'
            DB::table('book_copy')
                ->where('CopyID', $detail->CopyID)
                ->update(['Status' => 'Đang mượn']);

            $this->updateQuantityAvailable($detail->CopyID);
        }

        return redirect()->back()->with('success', 'Đã duyệt phiếu mượn!');
    }

    // ── FIX #3 + #4: Xác nhận trả sách, tính phạt nếu quá hạn ───────────────
    public function returned($id)
    {
        $borrowing = DB::table('borrowings')->where('borrowingsID', $id)->first();
        $detail    = DB::table('borrowdetail')->where('borrowingsID', $id)->first();

        // Tính tiền phạt quá hạn
        $fine = 0;
        if ($borrowing && $borrowing->DueDate) {
            $today   = \Carbon\Carbon::today();
            $dueDate = \Carbon\Carbon::parse($borrowing->DueDate);
            if ($today->gt($dueDate)) {
                $overdueDays = $today->diffInDays($dueDate);
                $fine        = $overdueDays * 5000; // 5.000 VNĐ/ngày
            }
        }

        DB::table('borrowings')->where('borrowingsID', $id)->update([
            'Status'     => 'Đã trả',
            'ReturnDate' => now(),
            'fine'       => $fine,
        ]);

        if ($detail) {
            DB::table('book_copy')
                ->where('CopyID', $detail->CopyID)
                ->update(['Status' => 'Còn sách']);
            $this->updateQuantityAvailable($detail->CopyID);
        }

        $msg = 'Đã xác nhận trả sách!';
        if ($fine > 0) {
            $msg .= ' Tiền phạt quá hạn: ' . number_format($fine) . ' VNĐ.';
        }

        return redirect()->back()->with('success', $msg);
    }

    // ── FIX #3: Từ chối phiếu — copy 'Chờ duyệt' → 'Còn sách' ───────────────
    public function reject($id)
    {
        $detail = DB::table('borrowdetail')->where('borrowingsID', $id)->first();

        DB::table('borrowings')->where('borrowingsID', $id)->update([
            'Status' => 'Từ chối',
        ]);

        if ($detail) {
            // Trả lại trạng thái bản sao về 'Còn sách'
            DB::table('book_copy')
                ->where('CopyID', $detail->CopyID)
                ->update(['Status' => 'Còn sách']);
            $this->updateQuantityAvailable($detail->CopyID);
        }

        return redirect()->back()->with('success', 'Đã từ chối phiếu mượn!');
    }

    public function create()
    {
        $readers     = DB::table('readers')->get();
        $copies      = DB::table('book_copy')
            ->join('book', 'book_copy.Book_ID', '=', 'book.Book_ID')
            ->where('book_copy.Status', 'Còn sách')
            ->select('book_copy.*', 'book.Title')
            ->get();
        $librarianId = Session::get('librarian.librarian_id');

        return view('librarian.borrowings.create', compact('readers', 'copies', 'librarianId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ReadID'  => 'required',
            'CopyID'  => 'required',
            'DueDate' => 'required|date|after:today',
        ], [
            'ReadID.required'  => 'Vui lòng chọn độc giả.',
            'CopyID.required'  => 'Vui lòng chọn bản sao sách.',
            'DueDate.required' => 'Vui lòng chọn hạn trả.',
            'DueDate.after'    => 'Hạn trả phải sau hôm nay.',
        ]);

        $librarianId = Session::get('librarian.librarian_id');

        // Kiểm tra giới hạn 3 quyển
        $activeBorrows = DB::table('borrowings')
            ->where('ReadID', $request->ReadID)
            ->whereIn('status', ['Chờ duyệt', 'Đang mượn'])
            ->count();

        if ($activeBorrows >= 3) {
            return back()->with('error', 'Độc giả này đang mượn tối đa 3 quyển sách!');
        }

        $copy = DB::table('book_copy')
            ->where('CopyID', $request->CopyID)
            ->where('Status', 'Còn sách')
            ->first();

        if (!$copy) {
            return back()->with('error', 'Bản sao này không còn khả dụng!');
        }

        $borrowingsID = DB::table('borrowings')->insertGetId([
            'borrowDate'  => now(),
            'DueDate'     => $request->DueDate,
            'ReturnDate'  => null,
            'status'      => 'Đang mượn',
            'renewed'     => 0,
            'fine'        => 0,
            'ReadID'      => $request->ReadID,
            'LibrarianID' => $librarianId,
        ]);

        DB::table('borrowdetail')->insert([
            'borrowingsID'        => $borrowingsID,
            'Book_ID'             => $copy->Book_ID,
            'CopyID'              => $copy->CopyID,
            'BookConditionBefore' => $request->BookConditionBefore ?? 'Tốt',
            'BookConditionAfter'  => null,
        ]);

        DB::table('book_copy')
            ->where('CopyID', $copy->CopyID)
            ->update(['Status' => 'Đang mượn']);

        $this->updateQuantityAvailable($copy->CopyID);

        return redirect()->route('librarian.borrowings.index')
            ->with('success', 'Thêm phiếu mượn thành công!');
    }

    // ── Helper: cập nhật QuantityAvailable ────────────────────────────────────
    private function updateQuantityAvailable($copyId): void
    {
        $bookId    = DB::table('book_copy')->where('CopyID', $copyId)->value('Book_ID');
        $available = DB::table('book_copy')
            ->where('Book_ID', $bookId)
            ->where('Status', 'Còn sách')
            ->count();

        DB::table('book')
            ->where('Book_ID', $bookId)
            ->update(['QuantityAvailable' => $available]);
    }
}
