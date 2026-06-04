<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $keyword    = $request->keyword ?? '';
        $catID      = $request->catID ?? '';
        $status     = $request->status ?? '';
        $sort       = $request->sort ?? 'newest';

        $query = DB::table('book')
            ->leftJoin('category', 'book.catID', '=', 'category.catID')
            ->leftJoin('publisher', 'book.PublisherID', '=', 'publisher.PublisherID')
            ->select('book.*', 'category.CatName', 'publisher.PublisherName');

        // Tìm theo từ khóa
        if ($keyword) {
            $query->where(function($q) use ($keyword) {
                $q->where('book.Title', 'like', "%$keyword%")
                    ->orWhere('book.Author', 'like', "%$keyword%");
            });
        }

        // Lọc theo thể loại
        if ($catID) {
            $query->where('book.catID', $catID);
        }

        // Lọc theo trạng thái
        if ($status === 'available') {
            $query->where('book.QuantityAvailable', '>', 0);
        } elseif ($status === 'unavailable') {
            $query->where('book.QuantityAvailable', 0);
        }

        // Sắp xếp
        if ($sort === 'newest') {
            $query->orderBy('book.Book_ID', 'desc');
        } elseif ($sort === 'az') {
            $query->orderBy('book.Title', 'asc');
        } elseif ($sort === 'available') {
            $query->orderBy('book.QuantityAvailable', 'desc');
        }

        $books      = $query->paginate(12);
        $categories = DB::table('category')->get();
        $totalBooks = DB::table('book')->count();

        return view('user.search', compact(
            'books', 'categories',
            'keyword', 'catID', 'status', 'sort',
            'totalBooks'
        ));
    }
}
