<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks      = DB::table('book')->count();
        $totalReaders    = DB::table('readers')->count();
        $totalBorrowing  = DB::table('borrowings')->where('Status', 'Đang mượn')->count();
        $totalLibrarians = DB::table('librarian')->count();

        $books      = DB::table('book')
            ->leftJoin('category', 'book.catID', '=', 'category.catID')
            ->select('book.*', 'category.CatName')
            ->orderBy('book.Book_ID', 'desc')
            ->take(8)
            ->get();

        $categories = DB::table('category')->get();

        // ✅ Top 5 sách được mượn nhiều nhất
        $mostBorrowedBooks = DB::table('borrowdetail')
            ->join('book', 'borrowdetail.Book_ID', '=', 'book.Book_ID')
            ->select('book.Book_ID', 'book.Title', DB::raw('COUNT(*) as borrow_count'))
            ->groupBy('book.Book_ID', 'book.Title')
            ->orderByDesc('borrow_count')
            ->limit(5)
            ->get();

        // ✅ Top 5 sinh viên mượn sách nhiều nhất
        $mostActiveReaders = DB::table('borrowings')
            ->join('readers', 'borrowings.ReadID', '=', 'readers.ReadID')
            ->select(
                'readers.ReadID',
                'readers.FullName',
                'readers.Email',
                'readers.Phone',
                DB::raw('COUNT(*) as borrow_count')
            )
            ->groupBy('readers.ReadID', 'readers.FullName', 'readers.Email', 'readers.Phone')
            ->orderByDesc('borrow_count')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalBooks', 'totalReaders', 'totalBorrowing', 'totalLibrarians',
            'books', 'categories',
            'mostBorrowedBooks', 'mostActiveReaders'
        ));
    }
}
