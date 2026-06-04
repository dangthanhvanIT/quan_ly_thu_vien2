<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // Hiển thị trang login
    public function showLogin()
    {
        if (Session::get('admin')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    // Xử lý đăng nhập
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required'    => 'Vui lòng nhập tên tài khoản.',
            'email.email'       => 'Email không hợp lệ.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min'      => 'Mật khẩu ít nhất 6 ký tự.',
        ]);

        // Tìm tài khoản trong DB
        $account = DB::table('account')
            ->where('email', $request->email)
            ->where('Role', 'admin')
            ->first();

        // Kiểm tra Bcrypt
        if ($account && Hash::check($request->password, $account->password)) {
            Session::put('admin', [
                'id'   => $account->AccountID,
                'name' => $account->Name,
                'role' => $account->Role,
            ]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'login' => 'Tên tài khoản hoặc mật khẩu không đúng.',
        ])->withInput();
    }

    // Đăng xuất
    public function logout()
    {
        Session::forget('admin');
        return redirect()->route('admin.login');
    }
}
