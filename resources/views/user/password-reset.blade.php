<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt lại mật khẩu – Thư Viện Tạ Quang Bửu</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Be Vietnam Pro',sans-serif;background:#f0f4f8;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;}
        .box{background:#fff;border-radius:16px;padding:36px;width:100%;max-width:440px;box-shadow:0 4px 24px rgba(21,101,192,.12);}
        h2{color:#1565C0;font-size:22px;margin-bottom:6px;}
        p.sub{color:#607d8b;font-size:13px;margin-bottom:24px;}
        label{font-size:12px;font-weight:700;color:#607d8b;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px;}
        input{width:100%;padding:10px 14px;border:2px solid #dde3ea;border-radius:10px;font-size:14px;font-family:inherit;margin-bottom:16px;box-sizing:border-box;}
        input:focus{outline:none;border-color:#1976D2;}
        button{background:#1976D2;color:#fff;border:none;padding:12px 28px;border-radius:10px;font-size:14px;font-weight:700;cursor:pointer;font-family:inherit;width:100%;}
        button:hover{background:#0d47a1;}
        .alert-error{background:#fee2e2;color:#b91c1c;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-weight:600;font-size:14px;}
    </style>
</head>
<body>
<div class="box">
    <h2>🔑 Đặt lại mật khẩu</h2>
    <p class="sub">Nhập mật khẩu mới cho tài khoản của bạn.</p>

    @if(session('error'))
        <div class="alert-error">❌ {{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('user.password.reset.post') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="hidden" name="email" value="{{ $email }}">

        <label>Mật khẩu mới</label>
        <input type="password" name="new_password" placeholder="Tối thiểu 6 ký tự" required>

        <label>Xác nhận mật khẩu mới</label>
        <input type="password" name="new_password_confirmation" placeholder="Nhập lại mật khẩu mới" required>

        <button type="submit">💾 Xác nhận đặt lại mật khẩu</button>
    </form>
</div>
</body>
</html>
