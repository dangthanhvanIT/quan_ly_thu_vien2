<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Thư viện Tạ Quang Bửu</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #c8e6f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: #fff;
            border-radius: 20px;
            padding: 48px 52px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            text-align: center;
        }

        .subtitle {
            font-size: 14px;
            color: #555;
            margin-bottom: 4px;
        }

        .title {
            font-size: 32px;
            font-weight: 800;
            color: #111;
            line-height: 1.2;
            margin-bottom: 32px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            color: #333;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1.5px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: border 0.2s;
        }

        .form-group input:focus {
            border-color: #5bb8f5;
        }

        .form-group input.is-invalid {
            border-color: #e74c3c;
        }

        .forgot {
            text-align: right;
            margin-top: 6px;
            font-size: 13px;
            color: #555;
            cursor: pointer;
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            background: #a8c4d4;
            color: #fff;
            font-size: 17px;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s;
        }

        .btn-login:hover {
            background: #5bb8f5;
        }

        .error-msg {
            background: #fdecea;
            color: #c0392b;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 16px;
            text-align: left;
        }
    </style>
</head>
<body>
<div class="card">
    <p class="subtitle">cổng thông tin</p>
    <h1 class="title">THƯ VIỆN<br>TẠ QUANG BỬU</h1>

    {{-- Hiển thị lỗi --}}
    @if ($errors->has('login'))
        <div class="error-msg">{{ $errors->first('login') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf

        <div class="form-group">
            <label>Tên tài khoản</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Nhập email..."
                class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
            >
            @error('email')
            <small style="color:#e74c3c">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Mật khẩu</label>
            <input
                type="password"
                name="password"
                placeholder="Nhập mật khẩu..."
                class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
            >
            @error('password')
            <small style="color:#e74c3c">{{ $message }}</small>
            @enderror
            <p class="forgot">Quên mật khẩu?</p>
        </div>

        <button type="submit" class="btn-login">Đăng nhập</button>
    </form>
</div>
</body>
</html>
