<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class UserAuthController extends Controller
{
    public function showLogin()
    {
        if (Session::get('user')) return redirect()->route('user.home');

        $classes = DB::table('class')
            ->leftJoin('major', 'class.MajorID', '=', 'major.MajorID')
            ->leftJoin('school_year', 'class.School_year_id', '=', 'school_year.School_year_id')
            ->select(
                'class.classID',
                'class.className',
                'class.Course',
                'class.MajorID',
                'major.MajorName',
                'school_year.year_start',
                'school_year.year_end'
            )
            ->orderBy('class.className')
            ->get();

        return view('user.auth.login', compact('classes'));
    }

    public function showRegister()
    {
        if (Session::get('user')) return redirect()->route('user.home');
        return redirect()->route('user.login')->with('open_register', true);
    }

    public function register(Request $request)
    {
        $request->validate([
            'Name'     => 'required|max:255',
            'email'    => 'required|email|unique:account,email',
            'password' => 'required|min:6|confirmed',
            'Phone'    => 'nullable|max:20',
            'gender'   => 'nullable',
            'classID'  => 'nullable',
            'MajorID'  => 'nullable',
            'DateOfBirth' => 'nullable|date',
            'hometown'    => 'nullable|string|max:255',
            'Address'     => 'nullable|string|max:500',
        ], [
            'Name.required'      => 'Vui lòng nhập họ tên.',
            'email.required'     => 'Vui lòng nhập email.',
            'email.email'        => 'Email không hợp lệ.',
            'email.unique'       => 'Email đã được sử dụng.',
            'password.required'  => 'Vui lòng nhập mật khẩu.',
            'password.min'       => 'Mật khẩu ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        // Tạo tài khoản
        $accountID = DB::table('account')->insertGetId([
            'Name'     => $request->Name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'Role'     => 'user',
        ]);

        // Tạo độc giả kèm thông tin đầy đủ
        DB::table('readers')->insert([
            'FullName'    => $request->Name,
            'Email'       => $request->email,
            'Phone'       => $request->Phone,
            'gender'      => $request->gender,
            'DateOfBirth' => $request->DateOfBirth,
            'hometown'    => $request->hometown,
            'Address'     => $request->Address,
            'classID'     => $request->classID ?: null,
            'MajorID'     => $request->MajorID ?: null,
            'AccountID'   => $accountID,
            'Status'      => 'Hoạt động',
        ]);
        return redirect()->route('user.login')
            ->with('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required',
            'password' => 'required',
        ], [
            'email.required'    => 'Vui lòng nhập email.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $account = DB::table('account')
            ->where('email', $request->email)
            ->where('Role', 'user')
            ->first();

        if ($account && Hash::check($request->password, $account->password)) {
            Session::put('user', [
                'id'    => $account->AccountID,
                'name'  => $account->Name,
                'email' => $account->email,
            ]);
            return redirect()->route('user.home');
        }

        return back()->withErrors([
            'login' => 'Email hoặc mật khẩu không đúng.',
        ])->withInput();
    }

    public function logout()
    {
        Session::forget('user');
        return redirect()->route('user.login');
    }
}
