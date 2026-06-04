<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    public function index()
    {
        // Sách mới nhập kho
        $books = DB::table('book')
            ->leftJoin('category', 'book.catID', '=', 'category.catID')
            ->select('book.*', 'category.CatName')
            ->orderBy('book.Book_ID', 'desc')
            ->take(8)
            ->get();

        // Thể loại
        $categories = DB::table('category')->get();

        // Thống kê mượn sách (mặc định = 0)
        $dangMuon = 0;
        $sapHan   = 0;
        $daTra    = 0;
        $quaHan   = 0;

        // Chỉ tính nếu đã đăng nhập
        $userSession = Session::get('user');
        if ($userSession) {
            $reader = DB::table('readers')
                ->where('AccountID', $userSession['id'])
                ->first();

            if ($reader) {
                $readID = $reader->ReadID;

                $dangMuon = DB::table('borrowings')
                    ->where('ReadID', $readID)
                    ->where('Status', 'Đang mượn')
                    ->count();

                $sapHan = DB::table('borrowings')
                    ->where('ReadID', $readID)
                    ->where('Status', 'Đang mượn')
                    ->whereDate('DueDate', '<=', now()->addDays(3))
                    ->whereDate('DueDate', '>=', now())
                    ->count();

                $daTra = DB::table('borrowings')
                    ->where('ReadID', $readID)
                    ->where('Status', 'Đã trả')
                    ->count();

                $quaHan = DB::table('borrowings')
                    ->where('ReadID', $readID)
                    ->where('Status', 'Đang mượn')
                    ->whereDate('DueDate', '<', now())
                    ->count();
            }
        }

        return view('user.home', compact(
            'books', 'categories',
            'dangMuon', 'sapHan', 'daTra', 'quaHan'
        ));
    }
    public function show($id)
    {
        $book = DB::table('book')
            ->leftJoin('category', 'book.catID', '=', 'category.catID')
            ->where('book.Book_ID', $id)
            ->first();

        if (!$book) abort(404);

        $availableCopies = DB::table('book_copy')
            ->where('Book_ID', $id)
            ->where('Status', 'Còn sách')
            ->count();

        return view('user.book-detail', compact('book', 'availableCopies'));
    }
}
