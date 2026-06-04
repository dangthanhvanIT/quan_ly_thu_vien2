<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập thủ thư</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI',sans-serif; background:#c8e6f5; display:flex; justify-content:center; align-items:center; min-height:100vh; }
        .card { background:#fff; border-radius:16px; padding:40px; width:400px; box-shadow:0 4px 20px rgba(0,0,0,0.1); }
        h2 { text-align:center; margin-bottom:8px; color:#1a7abf; font-size:24px; }
        p.sub { text-align:center; color:#999; font-size:13px; margin-bottom:28px; }
        label { font-size:14px; font-weight:600; color:#444; }
        input { width:100%; padding:12px; border:1.5px solid #ddd; border-radius:10px; font-size:14px; margin:8px 0 16px; }
        input:focus { outline:none; border-color:#1a7abf; }
        button { width:100%; padding:14px; background:#1a7abf; color:#fff; border:none; border-radius:10px; font-size:15px; font-weight:700; cursor:pointer; }
        button:hover { background:#1565a8; }
        .error { background:#fdecea; color:#e74c3c; padding:10px; border-radius:8px; margin-bottom:16px; font-size:13px; }
    </style>
</head>
<body>
<div class="card">
    <h2>📚 Thủ Thư</h2>
    <p class="sub">Thư Viện Tạ Quang Bửu</p>

    @if($errors->has('login'))
        <div class="error">{{ $errors->first('login') }}</div>
    @endif

    <form method="POST" action="{{ route('librarian.login.post') }}">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Nhập email..." required>

        <label>Mật khẩu</label>
        <input type="password" name="password" placeholder="Nhập mật khẩu..." required>

        <button type="submit">Đăng nhập</button>
    </form>
</div>
</body>
</html>
