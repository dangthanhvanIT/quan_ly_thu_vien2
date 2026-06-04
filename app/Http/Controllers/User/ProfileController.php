<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /* ========================================================
     * HIỂN THỊ TRANG HỒ SƠ
     * ======================================================== */
    public function index()
    {
        $user = Session::get('user');
        if (!$user) return redirect()->route('user.login');

        $account = DB::table('account')->where('AccountID', $user['id'])->first();

        $reader = DB::table('readers')
            ->leftJoin('class', 'readers.classID', '=', 'class.classID')
            ->leftJoin('major', 'readers.MajorID', '=', 'major.MajorID')
            ->where('readers.AccountID', $user['id'])
            ->select(
                'readers.*',
                'class.className as ClassName',
                'major.MajorName'
            )
            ->first();

        $stats = ['dangMuon' => 0, 'daTra' => 0, 'quaHan' => 0];

        if ($reader) {
            $stats['dangMuon'] = DB::table('borrowings')
                ->where('ReadID', $reader->ReadID)
                ->where('Status', 'Đang mượn')
                ->count();

            $stats['daTra'] = DB::table('borrowings')
                ->where('ReadID', $reader->ReadID)
                ->where('Status', 'Đã trả')
                ->count();

            $stats['quaHan'] = DB::table('borrowings')
                ->where('ReadID', $reader->ReadID)
                ->where('Status', 'Đang mượn')
                ->whereDate('DueDate', '<', now())
                ->count();
        }

        return view('user.profile', compact('account', 'reader', 'stats'));
    }

    /* ========================================================
     * CẬP NHẬT THÔNG TIN CÁ NHÂN
     * ======================================================== */
    public function update(Request $request)
    {
        $user = Session::get('user');
        if (!$user) return redirect()->route('user.login');

        $request->validate([
            'FullName'    => 'required|string|max:255',
            'Phone'       => 'nullable|string|max:20',
            'Address'     => 'nullable|string|max:500',
            'hometown'    => 'nullable|string|max:255',
            'gender'      => 'nullable|in:Nam,Nữ,Khác',
            'DateOfBirth' => 'nullable|date',
        ]);

        DB::table('readers')
            ->where('AccountID', $user['id'])
            ->update([
                'FullName'    => $request->FullName,
                'Phone'       => $request->Phone,
                'Address'     => $request->Address,
                'hometown'    => $request->hometown,
                'gender'      => $request->gender,
                'DateOfBirth' => $request->DateOfBirth,
            ]);

        // Cập nhật tên trong session
        $userData         = Session::get('user');
        $userData['name'] = $request->FullName;
        Session::put('user', $userData);

        return back()->with('success', 'Cập nhật thông tin thành công!');
    }

    /* ========================================================
     * ĐỔI MẬT KHẨU
     * ======================================================== */
    public function changePassword(Request $request)
    {
        $user = Session::get('user');
        if (!$user) return redirect()->route('user.login');

        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ]);

        $account = DB::table('account')->where('AccountID', $user['id'])->first();

        if (!Hash::check($request->current_password, $account->password)) {
            return back()->with('password_error', 'Mật khẩu hiện tại không đúng!');
        }

        DB::table('account')
            ->where('AccountID', $user['id'])
            ->update(['password' => Hash::make($request->new_password)]);

        return back()->with('password_success', 'Đổi mật khẩu thành công!');
    }

    /* ========================================================
     * QUÊN MẬT KHẨU – GỬI EMAIL ĐẶT LẠI
     * ======================================================== */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // Kiểm tra email có tồn tại không
        $account = DB::table('account')->where('email', $request->email)->first();

        if (!$account) {
            return back()->with('forgot_error', 'Email này không tồn tại trong hệ thống!');
        }

        // Tạo token ngẫu nhiên
        $token = Str::random(64);

        // Lưu token vào bảng password_resets
        // (Chạy migration bên dưới nếu chưa có bảng này)
        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            [
                'email'      => $request->email,
                'token'      => Hash::make($token),
                'created_at' => now(),
            ]
        );

        // Link đặt lại mật khẩu gửi về email
        $resetLink = route('user.password.reset', ['token' => $token, 'email' => $request->email]);

        // Gửi mail
        // Đảm bảo đã cấu hình MAIL_* trong file .env
        try {
            Mail::send([], [], function ($message) use ($request, $resetLink) {
                $message->to($request->email)
                    ->subject('Đặt lại mật khẩu – Thư Viện Tạ Quang Bửu')
                    ->html("
                        <div style='font-family:sans-serif;max-width:480px;margin:0 auto;'>
                            <h2 style='color:#1565C0;'>Đặt lại mật khẩu</h2>
                            <p>Bạn nhận được email này vì đã yêu cầu đặt lại mật khẩu tại hệ thống Thư Viện Tạ Quang Bửu.</p>
                            <p style='margin:20px 0;'>
                                <a href='{$resetLink}'
                                   style='background:#1976D2;color:#fff;padding:12px 24px;border-radius:8px;text-decoration:none;font-weight:700;display:inline-block;'>
                                    🔑 Đặt lại mật khẩu
                                </a>
                            </p>
                            <p style='color:#607d8b;font-size:13px;'>
                                Liên kết có hiệu lực trong <strong>60 phút</strong>.<br>
                                Nếu bạn không yêu cầu, hãy bỏ qua email này.
                            </p>
                        </div>
                    ");
            });
        } catch (\Exception $e) {
            // Nếu chưa cấu hình mail thì trả lỗi thân thiện
            return back()->with('forgot_error', 'Không thể gửi email lúc này. Vui lòng liên hệ thủ thư để được hỗ trợ.');
        }

        return back()->with('forgot_success', 'Email đặt lại mật khẩu đã được gửi! Vui lòng kiểm tra hộp thư.');
    }

    /* ========================================================
     * HIỂN THỊ FORM ĐẶT LẠI MẬT KHẨU (từ link email)
     * ======================================================== */
    public function showResetForm(Request $request)
    {
        return view('user.password-reset', [
            'token' => $request->token,
            'email' => $request->email,
        ]);
    }

    /* ========================================================
     * XỬ LÝ ĐẶT LẠI MẬT KHẨU MỚI
     * ======================================================== */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'                 => 'required|email',
            'token'                 => 'required',
            'new_password'          => 'required|min:6|confirmed',
        ]);

        // Tìm bản ghi reset
        $record = DB::table('password_resets')
            ->where('email', $request->email)
            ->first();

        if (!$record) {
            return back()->with('error', 'Yêu cầu đặt lại mật khẩu không hợp lệ!');
        }

        // Kiểm tra token có khớp không
        if (!Hash::check($request->token, $record->token)) {
            return back()->with('error', 'Liên kết không hợp lệ hoặc đã hết hạn!');
        }

        // Kiểm tra token còn hiệu lực (60 phút)
        if (now()->diffInMinutes($record->created_at) > 60) {
            DB::table('password_resets')->where('email', $request->email)->delete();
            return back()->with('error', 'Liên kết đã hết hạn. Vui lòng gửi lại yêu cầu!');
        }

        // Cập nhật mật khẩu mới
        DB::table('account')
            ->where('email', $request->email)
            ->update(['password' => Hash::make($request->new_password)]);

        // Xóa token sau khi dùng
        DB::table('password_resets')->where('email', $request->email)->delete();

        return redirect()->route('user.login')
            ->with('success', 'Đặt lại mật khẩu thành công! Vui lòng đăng nhập.');
    }
}
