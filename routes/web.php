<?php

use App\Http\Controllers\Admin\ClassController;
use App\Http\Controllers\Admin\SchoolYearController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PublisherController;
use App\Http\Controllers\Admin\MajorController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\ReaderController;
use App\Http\Controllers\Admin\LibrarianController;
use App\Http\Controllers\Admin\BorrowingController;
use App\Http\Controllers\User\UserAuthController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\SearchController;
use App\Http\Controllers\User\BorrowController;
use App\Http\Controllers\User\HistoryController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Librarian\AuthController as LibrarianAuthController;
use App\Http\Controllers\Librarian\DashboardController as LibrarianDashboardController;
use App\Http\Controllers\Librarian\BorrowingController as LibrarianBorrowingController;
use App\Http\Controllers\Librarian\ReaderController as LibrarianReaderController;
use App\Http\Controllers\Librarian\BookController as LibrarianBookController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

// ===================== TRANG CHỦ USER =====================
Route::get('/', fn() => redirect()->route('user.home'));
Route::get('/trang-chu', [HomeController::class, 'index'])->name('user.home');
Route::get('/sach/{id}', [HomeController::class, 'show'])->name('user.book.show');
// ===================== SEARCH =====================
Route::get('/tim-kiem', [SearchController::class, 'index'])->name('user.search');

// ===================== USER AUTH =====================
Route::get('/dang-ky',    [UserAuthController::class, 'showRegister'])->name('user.register');
Route::post('/dang-ky',   [UserAuthController::class, 'register'])->name('user.register.post');
Route::get('/dang-nhap',  [UserAuthController::class, 'showLogin'])->name('user.login');
Route::post('/dang-nhap', [UserAuthController::class, 'login'])->name('user.login.post');
Route::post('/dang-xuat', [UserAuthController::class, 'logout'])->name('user.logout');

// ===================== USER HISTORY =====================
Route::get('/lich-su-muon', [HistoryController::class, 'index'])->name('user.history');
Route::get('/lich-su-muon/{id}', [HistoryController::class, 'show'])->name('user.history.show');
// ===================== USER PROFILE =====================
Route::get('/ca-nhan',               [ProfileController::class, 'index'])->name('user.profile');
Route::post('/ca-nhan/cap-nhat',     [ProfileController::class, 'update'])->name('user.profile.update');
Route::post('/ca-nhan/doi-mat-khau', [ProfileController::class, 'changePassword'])->name('user.profile.password');
Route::post('/ca-nhan/quen-mat-khau',[ProfileController::class, 'forgotPassword'])->name('user.profile.forgot');

// ===================== QUÊN MẬT KHẨU (từ link email) =====================
Route::get('/dat-lai-mat-khau',  [ProfileController::class, 'showResetForm'])->name('user.password.reset');
Route::post('/dat-lai-mat-khau', [ProfileController::class, 'resetPassword'])->name('user.password.reset.post');

// ===================== USER BORROW =====================
Route::post('/muon-sach', [BorrowController::class, 'store'])->name('user.borrow.store');
Route::get('/api/book-copies/{bookId}', function($bookId) {
    $copies = DB::table('book_copy')
        ->where('Book_ID', $bookId)
        ->where('Status', 'Còn sách')
        ->get();
    return response()->json($copies);
});
// ===================== Gia Han =====================
Route::post('/gia-han/{id}', [BorrowController::class, 'renew'])->name('user.borrow.renew');

// ===================== TRANG TĨNH =====================
Route::get('/lien-he', function () {
    return view('user.contact');
})->name('user.contact');

Route::post('/lien-he/gui', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
    ], [
        'name.required'    => 'Vui lòng nhập họ và tên.',
        'email.required'   => 'Vui lòng nhập email.',
        'email.email'      => 'Email không hợp lệ.',
        'subject.required' => 'Vui lòng nhập chủ đề.',
        'message.required' => 'Vui lòng nhập nội dung tin nhắn.',
    ]);

    DB::table('contact_messages')->insert([
        'name'       => $request->name,
        'email'      => $request->email,
        'phone'      => $request->phone,
        'department' => $request->department,
        'subject'    => $request->subject,
        'message'    => $request->message,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return back()->with('contact_success', 'Tin nhắn của bạn đã được gửi thành công! Chúng tôi sẽ phản hồi trong thời gian sớm nhất.');
})->name('user.contact.send');

Route::get('/dich-vu', function () {
    return view('user.services');
})->name('user.services');

// ===================== TIN TỨC USER =====================
Route::get('/tin-tuc', function () {
    $news = DB::table('news')->orderByDesc('created_at')->get();
    return view('user.news', compact('news'));
})->name('user.news');

// *** ROUTE MỚI: Trang chi tiết tin tức ***
Route::get('/tin-tuc/{id}', function ($id) {
    $item = DB::table('news')->where('id', $id)->first();
    if (!$item) {
        abort(404);
    }
    return view('user.news-detail', compact('item'));
})->name('user.news.show');

Route::get('/tro-giup', function () {
    return view('user.help');
})->name('user.help');

// ===================== ADMIN AUTH =====================
Route::get('/admin/login',  [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout',[AuthController::class, 'logout'])->name('admin.logout');

// ===================== LIBRARIAN AUTH =====================
Route::get('/librarian/login',   [LibrarianAuthController::class, 'showLogin'])->name('librarian.login');
Route::post('/librarian/login',  [LibrarianAuthController::class, 'login'])->name('librarian.login.post');
Route::post('/librarian/logout', [LibrarianAuthController::class, 'logout'])->name('librarian.logout');

// ===================== ADMIN ROUTES =====================
Route::middleware('admin')->group(function () {

    Route::get('/bang-dieu-khien', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {

        Route::resource('categories', CategoryController::class);
        Route::resource('publishers', PublisherController::class);
        Route::resource('majors',     MajorController::class);


        Route::post('borrowings/{id}/approve',  [BorrowingController::class, 'approve'])->name('borrowings.approve');
        Route::post('borrowings/{id}/reject',   [BorrowingController::class, 'reject'])->name('borrowings.reject');
        Route::post('borrowings/{id}/returned', [BorrowingController::class, 'returned'])->name('borrowings.returned');


        Route::get('books/{id}/copies',        [BookController::class, 'copies'])->name('books.copies');
        Route::post('books/{id}/copies',       [BookController::class, 'storeCopy'])->name('books.storeCopy');
        Route::put('books/copies/{copyId}',    [BookController::class, 'updateCopy'])->name('books.updateCopy');
        Route::delete('books/copies/{copyId}', [BookController::class, 'destroyCopy'])->name('books.destroyCopy');
        Route::post('readers/{id}/toggle', [ReaderController::class, 'toggleStatus'])->name('readers.toggle');

        Route::resource('books',      BookController::class);
        Route::resource('readers',    ReaderController::class);
        Route::resource('librarians', LibrarianController::class);
        Route::resource('borrowings', BorrowingController::class);
        Route::resource('classes',    ClassController::class);
        Route::resource('news',       NewsController::class);
        Route::resource('school-years', SchoolYearController::class)->names([
            'index'   => 'school_years.index',
            'create'  => 'school_years.create',
            'store'   => 'school_years.store',
            'show'    => 'school_years.show',
            'edit'    => 'school_years.edit',
            'update'  => 'school_years.update',
            'destroy' => 'school_years.destroy',
        ]);
    });
});

// ===================== LIBRARIAN ROUTES =====================
Route::middleware('librarian')->prefix('librarian')->name('librarian.')->group(function () {
    Route::get('/dashboard', [LibrarianDashboardController::class, 'index'])->name('dashboard');

    Route::get('/borrowings',                [LibrarianBorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/create',  [LibrarianBorrowingController::class, 'create'])->name('borrowings.create');
    Route::post('/borrowings',        [LibrarianBorrowingController::class, 'store'])->name('borrowings.store');
    Route::get('/borrowings/{id}',           [LibrarianBorrowingController::class, 'show'])->name('borrowings.show');
    Route::get('/borrowings/{id}/edit',      [LibrarianBorrowingController::class, 'edit'])->name('borrowings.edit');
    Route::put('/borrowings/{id}',           [LibrarianBorrowingController::class, 'update'])->name('borrowings.update');
    Route::post('/borrowings/{id}/approve',  [LibrarianBorrowingController::class, 'approve'])->name('borrowings.approve');
    Route::post('/borrowings/{id}/returned', [LibrarianBorrowingController::class, 'returned'])->name('borrowings.returned');
    Route::post('/borrowings/{id}/reject',   [LibrarianBorrowingController::class, 'reject'])->name('borrowings.reject');

    // Độc giả (thêm mới)
    Route::get('/readers',              [LibrarianReaderController::class, 'index'])->name('readers.index');
    Route::get('/readers/{id}',         [LibrarianReaderController::class, 'show'])->name('readers.show');
    Route::post('/readers/{id}/toggle', [LibrarianReaderController::class, 'toggleStatus'])->name('readers.toggle');

    // Sách
    Route::get('/books',      [LibrarianBookController::class, 'index'])->name('books.index');
    Route::get('/books/{id}', [LibrarianBookController::class, 'show'])->name('books.show');

    Route::get('/books/{id}/edit', [LibrarianBookController::class, 'edit'])
        ->name('books.edit');

    Route::put('/books/{id}', [LibrarianBookController::class, 'update'])
        ->name('books.update');

    Route::post('/books/{id}/add-copy', [LibrarianBookController::class, 'addCopy'])->name('books.addCopy');
    Route::put('/books/copies/{copyId}',    [LibrarianBookController::class, 'updateCopy'])->name('books.updateCopy');
    Route::delete('/books/copies/{copyId}', [LibrarianBookController::class, 'destroyCopy'])->name('books.destroyCopy');
    Route::get('/readers/{id}/edit',
        [LibrarianReaderController::class, 'edit'])
        ->name('readers.edit');

    Route::put('/readers/{id}',
        [LibrarianReaderController::class, 'update'])
        ->name('readers.update');

    Route::delete('/readers/{id}',
        [LibrarianReaderController::class, 'destroy'])
        ->name('readers.destroy');



});
