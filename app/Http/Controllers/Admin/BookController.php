<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    public function index()
    {
        $books = DB::table('book')
            ->leftJoin('category', 'book.catID', '=', 'category.catID')
            ->leftJoin('publisher', 'book.PublisherID', '=', 'publisher.PublisherID')
            ->leftJoin('major', 'book.MajorID', '=', 'major.MajorID')
            ->select('book.*', 'category.CatName', 'publisher.PublisherName', 'major.MajorName')
            ->paginate(10);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $categories = DB::table('category')->get();
        $publishers = DB::table('publisher')->get();
        $majors     = DB::table('major')->get();
        return view('admin.books.create', compact('categories', 'publishers', 'majors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Title'  => 'required|max:255',
            'Author' => 'required|max:255',
        ], [
            'Title.required'  => 'Vui lòng nhập tên sách.',
            'Author.required' => 'Vui lòng nhập tên tác giả.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('books', 'public');
        }

        DB::table('book')->insert([
            'Title'             => $request->Title,
            'Author'            => $request->Author,
            'publishYear'       => $request->publishYear,
            'QuantityTotal'     => $request->QuantityTotal ?? 0,
            'QuantityAvailable' => $request->QuantityTotal ?? 0,
            'ShelfLocation'     => $request->ShelfLocation,
            'Description'       => $request->Description,
            'PublisherID'       => $request->PublisherID,
            'catID'             => $request->catID,
            'MajorID'           => $request->MajorID,
            'image'             => $imagePath,
        ]);

        return redirect()->route('admin.books.index')
            ->with('success', 'Thêm sách thành công!');
    }

    public function edit($id)
    {
        $book       = DB::table('book')->where('Book_ID', $id)->first();
        $categories = DB::table('category')->get();
        $publishers = DB::table('publisher')->get();
        $majors     = DB::table('major')->get();
        return view('admin.books.edit', compact('book', 'categories', 'publishers', 'majors'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Title'  => 'required|max:255',
            'Author' => 'required|max:255',
        ]);

        $data = [
            'Title'             => $request->Title,
            'Author'            => $request->Author,
            'publishYear'       => $request->publishYear,
            'QuantityTotal'     => $request->QuantityTotal ?? 0,
            'QuantityAvailable' => $request->QuantityAvailable ?? 0,
            'ShelfLocation'     => $request->ShelfLocation,
            'Description'       => $request->Description,
            'PublisherID'       => $request->PublisherID,
            'catID'             => $request->catID,
            'MajorID'           => $request->MajorID,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        DB::table('book')->where('Book_ID', $id)->update($data);

        return redirect()->route('admin.books.index')
            ->with('success', 'Cập nhật sách thành công!');
    }

    public function destroy($id)
    {
        DB::table('book')->where('Book_ID', $id)->delete();
        return redirect()->route('admin.books.index')
            ->with('success', 'Xóa sách thành công!');
    }
    public function copies($id)
    {
        $book = DB::table('book')
            ->leftJoin('category', 'book.catID', '=', 'category.catID')
            ->leftJoin('publisher', 'book.PublisherID', '=', 'publisher.PublisherID')
            ->where('book.Book_ID', $id)
            ->select('book.*', 'category.CatName', 'publisher.PublisherName')
            ->first();

        $copies = DB::table('book_copy')
            ->where('Book_ID', $id)
            ->orderBy('CopyID')
            ->get();

        return view('admin.books.copies', compact('book', 'copies'));
    }

    public function storeCopy(Request $request, $id)
    {
        $request->validate([
            'CopyCode' => 'required|max:50|unique:book_copy,CopyCode',
        ], [
            'CopyCode.required' => 'Vui lòng nhập mã bản sao.',
            'CopyCode.unique'   => 'Mã bản sao này đã tồn tại.',
        ]);

        DB::table('book_copy')->insert([
            'Book_ID'        => $id,
            'CopyCode'       => $request->CopyCode,
            'Status'         => 'Còn sách',
            'book_condition' => $request->book_condition ?? 'Tốt',
        ]);

        // Cập nhật lại số lượng
        $total = DB::table('book_copy')->where('Book_ID', $id)->count();
        $available = DB::table('book_copy')
            ->where('Book_ID', $id)
            ->where('Status', 'Còn sách')
            ->count();

        DB::table('book')->where('Book_ID', $id)->update([
            'QuantityTotal'     => $total,
            'QuantityAvailable' => $available,
        ]);

        return redirect()->route('admin.books.copies', $id)
            ->with('success', 'Thêm bản sao thành công!');
    }

    public function updateCopy(Request $request, $copyId)
    {
        $copy = DB::table('book_copy')->where('CopyID', $copyId)->first();

        DB::table('book_copy')->where('CopyID', $copyId)->update([
            'book_condition' => $request->book_condition,
            'Status'         => $request->Status,
        ]);

        // Cập nhật lại số lượng available
        $available = DB::table('book_copy')
            ->where('Book_ID', $copy->Book_ID)
            ->where('Status', 'Còn sách')
            ->count();

        DB::table('book')->where('Book_ID', $copy->Book_ID)->update([
            'QuantityAvailable' => $available,
        ]);

        return redirect()->route('admin.books.copies', $copy->Book_ID)
            ->with('success', 'Cập nhật bản sao thành công!');
    }

    public function destroyCopy($copyId)
    {
        $copy = DB::table('book_copy')->where('CopyID', $copyId)->first();
        DB::table('book_copy')->where('CopyID', $copyId)->delete();

        // Cập nhật lại số lượng
        $total = DB::table('book_copy')->where('Book_ID', $copy->Book_ID)->count();
        $available = DB::table('book_copy')
            ->where('Book_ID', $copy->Book_ID)
            ->where('Status', 'Còn sách')
            ->count();

        DB::table('book')->where('Book_ID', $copy->Book_ID)->update([
            'QuantityTotal'     => $total,
            'QuantityAvailable' => $available,
        ]);

        return redirect()->route('admin.books.copies', $copy->Book_ID)
            ->with('success', 'Xóa bản sao thành công!');
    }
}
