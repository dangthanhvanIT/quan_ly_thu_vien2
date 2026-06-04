<?php
namespace App\Http\Controllers\Librarian;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Session::get('librarian')) {
            return redirect()->route('librarian.dashboard');
        }
        return view('librarian.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required'    => 'Vui lòng nhập email.',
            'email.email'       => 'Email không hợp lệ.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min'      => 'Mật khẩu ít nhất 6 ký tự.',
        ]);

        $account = DB::table('account')
            ->where('email', $request->email)
            ->where('Role', 'librarian')
            ->first();

        if ($account && Hash::check($request->password, $account->password)) {
            // Lấy thông tin thủ thư
            $librarian = DB::table('librarian')
                ->where('LibrarianID', $account->LibrarianID)
                ->first();

            Session::put('librarian', [
                'id'           => $account->AccountID,
                'name'         => $account->Name,
                'role'         => $account->Role,
                'librarian_id' => $account->LibrarianID,
                'image'        => $librarian->image ?? null,
            ]);
            return redirect()->route('librarian.dashboard');
        }

        return back()->withErrors([
            'login' => 'Email hoặc mật khẩu không đúng.',
        ])->withInput();
    }

    public function logout()
    {
        Session::forget('librarian');
        return redirect()->route('librarian.login');
    }
}
