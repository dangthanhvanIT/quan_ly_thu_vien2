<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class HistoryController extends Controller
{
    public function index()
    {
        $user = Session::get('user');
        if (!$user) {
            return redirect()->route('user.login');
        }

        $reader = DB::table('readers')
            ->where('AccountID', $user['id'])
            ->first();

        if (!$reader) {
            return redirect()->route('user.home')
                ->with('error', 'Không tìm thấy thông tin độc giả!');
        }

        $borrowings = DB::table('borrowings')
            ->leftJoin('borrowdetail', 'borrowings.borrowingsID', '=', 'borrowdetail.borrowingsID')
            ->leftJoin('book_copy', 'borrowdetail.CopyID', '=', 'book_copy.CopyID')
            ->leftJoin('book', 'book_copy.Book_ID', '=', 'book.Book_ID')
            ->where('borrowings.ReadID', $reader->ReadID)
            ->select(
                'borrowings.*',
                'book.Title as BookTitle',
                'book_copy.CopyCode',
                'borrowdetail.LoanDetailID'
            )
            ->orderBy('borrowings.borrowingsID', 'desc')
            ->paginate(10);

        // ── FIX #4: Tính tiền phạt và tự động cập nhật fine vào DB ────────────
        $today = Carbon::today();
        foreach ($borrowings as $b) {
            $b->fine_amount = 0;
            $b->overdue_days = 0;

            if (isset($borrowing->status) && $borrowing->status === 'Dang mượn' && $borrowing->DueDate) {
                $dueDate = Carbon::parse($b->DueDate);
                if ($today->gt($dueDate)) {
                    $b->overdue_days = $today->diffInDays($dueDate);
                    $b->fine_amount  = $b->overdue_days * 5000;

                    // Cập nhật tiền phạt vào DB nếu chưa có
                    if ($b->fine != $b->fine_amount) {
                        DB::table('borrowings')
                            ->where('borrowingsID', $b->borrowingsID)
                            ->update(['fine' => $b->fine_amount]);
                    }
                }
            }
        }

        return view('user.history', compact('borrowings', 'reader'));
    }

    public function show($id)
    {
        $user = Session::get('user');
        if (!$user) {
            return redirect()->route('user.login');
        }

        $reader = DB::table('readers')
            ->where('AccountID', $user['id'])
            ->first();

        $borrowing = DB::table('borrowings')
            ->leftJoin('readers', 'borrowings.ReadID', '=', 'readers.ReadID')
            ->leftJoin('librarian', 'borrowings.LibrarianID', '=', 'librarian.LibrarianID')
            ->where('borrowings.borrowingsID', $id)
            ->where('borrowings.ReadID', $reader->ReadID) // Bảo vệ: chỉ xem phiếu của mình
            ->select(
                'borrowings.*',
                'readers.FullName as ReaderName',
                'readers.Phone as ReaderPhone',
                'readers.Email as ReaderEmail',
                'librarian.FullName as LibrarianName'
            )
            ->first();

        if (!$borrowing) {
            return redirect()->route('user.history')
                ->with('error', 'Không tìm thấy phiếu mượn!');
        }

        $detail = DB::table('borrowdetail')
            ->leftJoin('book_copy', 'borrowdetail.CopyID', '=', 'book_copy.CopyID')
            ->leftJoin('book', 'book_copy.Book_ID', '=', 'book.Book_ID')
            ->where('borrowdetail.borrowingsID', $id)
            ->select('borrowdetail.*', 'book.Title', 'book.Author', 'book_copy.CopyCode')
            ->first();

        // Tính phạt cho chi tiết
        $borrowing->fine_amount  = 0;
        $borrowing->overdue_days = 0;
        if (isset($borrowing->status) && $borrowing->status === 'Dang mượn' && $borrowing->DueDate){
            $today   = Carbon::today();
            $dueDate = Carbon::parse($borrowing->DueDate);
            if ($today->gt($dueDate)) {
                $borrowing->overdue_days = $today->diffInDays($dueDate);
                $borrowing->fine_amount  = $borrowing->overdue_days * 5000;
            }
        }

        return view('user.history-detail', compact('borrowing', 'detail'));
    }
}
