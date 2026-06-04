<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LibrarianController extends Controller
{
    public function index()
    {
        $librarians = DB::table('librarian')->paginate(10);
        return view('admin.librarians.index', compact('librarians'));
    }

    public function create()
    {
        return view('admin.librarians.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'FullName' => 'required|max:255',
            'Phone'    => 'required|max:20',
            'Email'    => 'required|email|unique:account,email',
            'password' => 'required|min:6',
        ], [
            'FullName.required' => 'Vui lòng nhập họ tên.',
            'Phone.required'    => 'Vui lòng nhập số điện thoại.',
            'Email.required'    => 'Vui lòng nhập email.',
            'Email.email'       => 'Email không hợp lệ.',
            'Email.unique'      => 'Email này đã có tài khoản.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min'      => 'Mật khẩu ít nhất 6 ký tự.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('librarians', 'public');
        }

        // Bước 1: Tạo thủ thư
        $librarianID = DB::table('librarian')->insertGetId([
            'FullName'    => $request->FullName,
            'DateOfBirth' => $request->DateOfBirth,
            'Email'       => $request->Email,
            'Phone'       => $request->Phone,
            'Role'        => $request->Role ?? 'Thủ thư',
            'image'       => $imagePath,
        ]);

        // Bước 2: Tạo account để thủ thư đăng nhập
        DB::table('account')->insert([
            'Name'        => $request->FullName,
            'email'       => $request->Email,
            'password'    => Hash::make($request->password),
            'Role'        => 'librarian',
            'LibrarianID' => $librarianID,
        ]);

        return redirect()->route('admin.librarians.index')
            ->with('success', 'Thêm thủ thư thành công!');
    }

    public function edit($id)
    {
        $librarian = DB::table('librarian')->where('LibrarianID', $id)->first();
        return view('admin.librarians.edit', compact('librarian'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'FullName' => 'required|max:255',
            'Phone'    => 'required|max:20',
        ]);

        $data = [
            'FullName'    => $request->FullName,
            'DateOfBirth' => $request->DateOfBirth,
            'Email'       => $request->Email,
            'Phone'       => $request->Phone,
            'Role'        => $request->Role,
        ];
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('librarians', 'public');
        }

        DB::table('librarian')->where('LibrarianID', $id)->update($data);

        // Cập nhật tên trong account nếu đổi tên
        DB::table('account')
            ->where('LibrarianID', $id)
            ->update(['Name' => $request->FullName]);

        return redirect()->route('admin.librarians.index')
            ->with('success', 'Cập nhật thủ thư thành công!');
    }

    public function destroy($id)
    {
        // Xóa account trước
        DB::table('account')->where('LibrarianID', $id)->delete();

        // Sau đó xóa thủ thư
        DB::table('librarian')->where('LibrarianID', $id)->delete();

        return redirect()->route('admin.librarians.index')
            ->with('success', 'Xóa thủ thư thành công!');
    }
}
