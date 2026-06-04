<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - Thư viện Tạ Quang Bửu</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #c8e6f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }
        .card {
            background: #fff;
            border-radius: 20px;
            padding: 48px 52px;
            width: 100%;
            max-width: 460px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            text-align: center;
        }
        .title { font-size: 24px; font-weight: 800; color: #111; margin-bottom: 28px; }
        .form-group { text-align: left; margin-bottom: 16px; }
        .form-group label { display:block; font-size:14px; color:#333; margin-bottom:8px; font-weight:500; }
        .form-group input,
        .form-group select {
            width: 100%; padding: 13px 16px;
            border: 1.5px solid #ddd; border-radius: 10px;
            font-size: 14px; outline: none; transition: border 0.2s;
            background: #fff;
        }
        .form-group input:focus,
        .form-group select:focus { border-color: #1a7abf; }
        .info-box {
            background: #f0f8ff;
            border: 1.5px solid #c8e6f5;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
            color: #1a7abf;
            font-weight: 600;
            display: none;
            margin-top: 8px;
        }
        .btn {
            width: 100%; padding: 14px;
            background: #1a7abf; color: #fff;
            font-size: 16px; font-weight: 700;
            border: none; border-radius: 10px;
            cursor: pointer; margin-top: 8px;
            transition: background 0.2s;
        }
        .btn:hover { background: #1565a8; }
        .link-text { margin-top: 20px; font-size: 13px; color: #666; }
        .link-text a { color: #1a7abf; text-decoration: none; font-weight: 600; }
        .back-link {
            display: inline-block; margin-bottom: 20px;
            font-size: 13px; color: #888; text-decoration: none;
        }
        .back-link:hover { color: #1a7abf; }
    </style>
</head>
<body>
<div class="card">
    <a href="{{ route('user.home') }}" class="back-link">← Quay về trang chủ</a>
    <h1 class="title">Đăng ký tài khoản</h1>

    @if($errors->any())
        <div style="background:#fdecea;color:#e74c3c;padding:12px;border-radius:8px;margin-bottom:16px;text-align:left;">
            @foreach($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('user.register.post') }}">
        @csrf

        <div class="form-group">
            <label>Họ và tên</label>
            <input type="text" name="Name" value="{{ old('Name') }}" placeholder="Nhập họ tên...">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Nhập email...">
        </div>

        <div class="form-group">
            <label>Số điện thoại</label>
            <input type="text" name="Phone" value="{{ old('Phone') }}" placeholder="Nhập số điện thoại...">
        </div>

        <div class="form-group">
            <label>Giới tính</label>
            <select name="gender">
                <option value="">-- Chọn --</option>
                <option value="Nam" {{ old('gender') == 'Nam' ? 'selected' : '' }}>Nam</option>
                <option value="Nữ" {{ old('gender') == 'Nữ' ? 'selected' : '' }}>Nữ</option>
            </select>
        </div>
        <div class="form-group">
            <label>Ngày sinh</label>
            <input type="date" name="DateOfBirth" value="{{ old('DateOfBirth') }}">
        </div>

        <div class="form-group">
            <label>Quê quán</label>
            <input type="text" name="hometown" value="{{ old('hometown') }}" placeholder="Nhập quê quán...">
        </div>

        <div class="form-group">
            <label>Địa chỉ</label>
            <input type="text" name="Address" value="{{ old('Address') }}" placeholder="Nhập địa chỉ...">
        </div>

        <div class="form-group">
            <label>Lớp học</label>
            <select name="classID" id="classSelect">
                <option value="">-- Chọn lớp --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->classID }}" {{ old('classID') == $class->classID ? 'selected' : '' }}>
                        {{ $class->className }}
                    </option>
                @endforeach
            </select>

            {{-- Hiển thị tự động Ngành + Năm học --}}
            <div class="info-box" id="classInfo">
                <div id="majorInfo"></div>
                <div id="yearInfo"></div>
            </div>
        </div>

        <div class="form-group">
            <label>Mật khẩu</label>
            <input type="password" name="password" placeholder="Tối thiểu 6 ký tự...">
        </div>

        <div class="form-group">
            <label>Xác nhận mật khẩu</label>
            <input type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu...">
        </div>

        <button type="submit" class="btn">Đăng ký</button>
    </form>

    <p class="link-text">
        Đã có tài khoản? <a href="{{ route('user.login') }}">Đăng nhập</a>
    </p>
</div>

<script>
    document.getElementById('classSelect').addEventListener('change', function() {
        const classId = this.value;
        const infoBox = document.getElementById('classInfo');

        if (!classId) {
            infoBox.style.display = 'none';
            return;
        }

        fetch('/api/class-info/' + classId)
            .then(res => res.json())
            .then(data => {
                if (data) {
                    document.getElementById('majorInfo').textContent = '📚 Ngành: ' + (data.MajorName ?? 'N/A');
                    document.getElementById('yearInfo').textContent  = '📅 Năm học: ' + (data.year_start ?? '') + ' - ' + (data.year_end ?? '');
                    infoBox.style.display = 'block';
                }
            });
    });
</script>
</body>
</html>
