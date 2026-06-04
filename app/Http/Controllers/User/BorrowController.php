<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class BorrowController extends Controller
{
    public function store(Request $request)
    {
        $user = Session::get('user');
        if (!$user) {
            return redirect()->route('user.login')
                ->with('error', 'Vui lòng đăng nhập để mượn sách!');
        }

        $request->validate([
            'copy_id' => 'required|integer',
        ], [
            'copy_id.required' => 'Vui lòng chọn bản sao sách.',
        ]);

        $reader = DB::table('readers')
            ->where('AccountID', $user['id'])
            ->first();

        if (!$reader) {
            return back()->with('error', 'Không tìm thấy thông tin độc giả!');
        }

        // Kiểm tra giới hạn 3 cuốn
        $soSachDangMuon = DB::table('borrowings')
            ->where('ReadID', $reader->ReadID)
            ->whereIn('Status', ['Đang mượn', 'Chờ duyệt'])
            ->count();

        if ($soSachDangMuon >= 3) {
            return back()->with('error', 'Bạn chỉ được mượn tối đa 3 cuốn cùng lúc!');
        }

        $copy = DB::table('book_copy')
            ->where('CopyID', $request->copy_id)
            ->where('Status', 'Còn sách')
            ->first();

        if (!$copy) {
            return back()->with('error', 'Bản sao sách này không còn khả dụng, vui lòng thử lại!');
        }

        $dueDate   = Carbon::today()->addDays(14);
        $librarian = DB::table('librarian')->first();

        $borrowingsID = DB::table('borrowings')->insertGetId([
            'borrowDate'  => now(),
            'DueDate'     => $dueDate->toDateString(),
            'ReturnDate'  => null,
            'Status'      => 'Chờ duyệt',
            'renewed'     => 0,
            'fine'        => 0,
            'ReadID'      => $reader->ReadID,
            'LibrarianID' => $librarian->LibrarianID ?? null,
        ]);

        DB::table('borrowdetail')->insert([
            'borrowingsID'        => $borrowingsID,
            'Book_ID'             => $copy->Book_ID,
            'CopyID'              => $copy->CopyID,
            'BookConditionBefore' => 'Tốt',
            'BookConditionAfter'  => null,
        ]);

        DB::table('book_copy')
            ->where('CopyID', $copy->CopyID)
            ->update(['Status' => 'Chờ duyệt']);

        $available = DB::table('book_copy')
            ->where('Book_ID', $copy->Book_ID)
            ->where('Status', 'Còn sách')
            ->count();
        DB::table('book')
            ->where('Book_ID', $copy->Book_ID)
            ->update(['QuantityAvailable' => $available]);

        return redirect()->route('user.history')
            ->with('success', 'Đăng ký mượn sách thành công! Hạn trả: ' . $dueDate->format('d/m/Y') . '. Vui lòng chờ thủ thư duyệt.');
    }

    public function renew($id)
    {
        $user = Session::get('user');
        if (!$user) {
            return redirect()->route('user.login');
        }

        $reader = DB::table('readers')
            ->where('AccountID', $user['id'])
            ->first();

        if (!$reader) {
            return back()->with('error', 'Không tìm thấy thông tin độc giả!');
        }

        $borrowing = DB::table('borrowings')
            ->where('borrowingsID', $id)
            ->where('ReadID', $reader->ReadID)
            ->first();

        if (!$borrowing) {
            return back()->with('error', 'Không tìm thấy phiếu mượn!');
        }

        if ($borrowing->Status !== 'Đang mượn') {
            return back()->with('error', 'Chỉ có thể gia hạn phiếu đang trong trạng thái Đang mượn!');
        }

        if ($borrowing->renewed >= 1) {
            return back()->with('error', 'Mỗi phiếu mượn chỉ được gia hạn 1 lần!');
        }

        $newDueDate = Carbon::parse($borrowing->DueDate)->addDays(7);

        DB::table('borrowings')
            ->where('borrowingsID', $id)
            ->update([
                'DueDate' => $newDueDate->toDateString(),
                'renewed' => 1,
            ]);

        return back()->with('success', 'Gia hạn thành công! Hạn trả mới: ' . $newDueDate->format('d/m/Y'));
    }
}
