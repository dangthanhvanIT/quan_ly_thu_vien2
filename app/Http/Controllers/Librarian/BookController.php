<?php

namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    /**
     * HIỂN THỊ DANH SÁCH SÁCH (Giao diện giống Admin)
     */
    public function index(Request $request)
    {
        // 1. Dùng LEFT JOIN để lấy dữ liệu ngay trong 1 truy vấn duy nhất
        $query = DB::table('book')
            ->leftJoin('category', 'book.catID', '=', 'category.catID')
            ->leftJoin('publisher', 'book.PublisherID', '=', 'publisher.PublisherID')
            ->select(
                'book.*',
                // Dùng alias 'cat_name' và 'pub_name' để khớp với code Blade của bạn
                'category.CatName as cat_name',
                'publisher.PublisherName as pub_name'
            );

        // 2. Tìm kiếm và Lọc
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('book.Title', 'like', "%$s%")
                    ->orWhere('book.Author', 'like', "%$s%");
            });
        }

        if ($request->filled('category')) {
            $query->where('book.catID', $request->category);
        }

        // 3. Phân trang
        $books = $query->orderByDesc('book.Book_ID')->paginate(15)->withQueryString();

        // 4. Lấy danh sách thể loại để đổ vào bộ lọc (giả định cột là CategoryName)
        $categories = DB::table('category')->select('catID', 'CatName')->get();
        return view('librarian.books.index', compact('books', 'categories'));
    }
    /**
     * CHI TIẾT SÁCH & XEM DANH SÁCH BẢN SAO
     */
    public function show($id)
    {
        $book = DB::table('book')->where('Book_ID', $id)->first();

        if (!$book) {
            abort(404);
        }

        // Quét lấy tên Thể loại
        $cat = DB::table('category')->where('catID', $book->catID)->first();
        if ($cat) {
            $catArray = (array)$cat;
            unset($catArray['catID']);
            $book->cat_name = reset($catArray) ?: '—';
        } else {
            $book->cat_name = '—';
        }

        // Quét lấy tên Nhà xuất bản
        $pub = DB::table('publisher')->where('PublisherID', $book->PublisherID)->first();
        if ($pub) {
            $pubArray = (array)$pub;
            unset($pubArray['PublisherID']);
            $book->pub_name = reset($pubArray) ?: '—';
        } else {
            $book->pub_name = '—';
        }

        // Lấy danh sách các bản sao sách
        $copies = DB::table('book_copy')->where('Book_ID', $id)->orderBy('CopyCode')->get();

        return view('librarian.books.show', compact('book', 'copies'));
    }
    /**
     * HIỂN THỊ FORM CHỈNH SỬA SÁCH
     */
    public function edit($id)
    {
        $book = DB::table('book')
            ->where('Book_ID', $id)
            ->first();

        if (!$book) {
            abort(404, 'Không tìm thấy sách!');
        }

        $categories = DB::table('category')->get();
        $publishers = DB::table('publisher')->get();

        return view('librarian.books.edit', compact(
            'book',
            'categories',
            'publishers'
        ));
    }

    /**
     * CẬP NHẬT THÔNG TIN SÁCH
     */
    public function update(Request $request, $id)
    {
        // Validate dữ liệu (tùy chỉnh theo cột trong database của bạn)
        $request->validate([
            'Title' => 'required',
            'Author' => 'required',
            // ... thêm các validate khác nếu cần
        ]);

        // Cập nhật dữ liệu vào database
        DB::table('book')->where('Book_ID', $id)->update([
            'Title' => $request->Title,
            'Author' => $request->Author,
            'publishYear' => $request->publishYear,
            'QuantityTotal' => $request->QuantityTotal,
            'QuantityAvailable' => $request->QuantityAvailable,
            'ShelfLocation' => $request->ShelfLocation,
            'catID' => $request->catID,
            'PublisherID' => $request->PublisherID,
            'Description' => $request->Description,
            // Xử lý ảnh nếu có...
        ]);

        return redirect()->route('librarian.books.index')->with('success', 'Cập nhật sách thành công!');
    }

    /**
     * THÊM BẢN SAO SÁCH MỚI
     */
    public function addCopy(Request $request, $id)
    {
        $request->validate([
            'CopyCode' => 'required',
            'book_condition' => 'required'
        ]);

        $exists = DB::table('book_copy')->where('CopyCode', $request->CopyCode)->exists();
        if ($exists) {
            return redirect()->back()->with('error', 'Mã bản sao sách này đã tồn tại!');
        }

        DB::table('book_copy')->insert([
            'Book_ID' => $id,
            'CopyCode' => $request->CopyCode,
            'book_condition' => $request->book_condition,
            'Status' => 'Còn sách'
        ]);

        // Cập nhật số lượng kho ở bảng book
        DB::table('book')->where('Book_ID', $id)->increment('QuantityTotal');
        DB::table('book')->where('Book_ID', $id)->increment('QuantityAvailable');

        return redirect()->back()->with('success', 'Thêm bản sao sách mới thành công!');
    }

    /**
     * SỬA BẢN SAO SÁCH
     */
    public function updateCopy(Request $request, $copyId)
    {
        $request->validate([
            'book_condition' => 'required',
            'Status' => 'required'
        ]);

        DB::table('book_copy')
            ->where('CopyID', $copyId)
            ->orWhere('id', $copyId)
            ->update([
                'book_condition' => $request->book_condition,
                'Status' => $request->Status
            ]);

        return redirect()->back()->with('success', 'Cập nhật trạng thái bản sao thành công!');
    }

    /**
     * XÓA BẢN SAO SÁCH
     */
    public function destroyCopy($copyId)
    {
        $copy = DB::table('book_copy')->where('CopyID', $copyId)->orWhere('id', $copyId)->first();

        if ($copy) {
            $bookId = $copy->Book_ID;
            $currentStatus = $copy->Status;

            DB::table('book_copy')->where('CopyID', $copyId)->orWhere('id', $copyId)->delete();

            // Trừ bớt số lượng tương ứng trong kho tổng
            DB::table('book')->where('Book_ID', $bookId)->decrement('QuantityTotal');

            if ($currentStatus == 'Còn sách' || $currentStatus == 'Khả dụng') {
                DB::table('book')->where('Book_ID', $bookId)->decrement('QuantityAvailable');
            }
        }

        return redirect()->back()->with('success', 'Đã xóa bản sao sách thành công!');
    }
}
