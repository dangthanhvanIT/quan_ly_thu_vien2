<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập – Thư Viện Tạ Quang Bửu</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Be Vietnam Pro',sans-serif;background:linear-gradient(135deg,#0d47a1 0%,#1976D2 100%);min-height:100vh;display:flex;flex-direction:column;}
        .topbar{background:rgba(0,0,0,0.3);color:rgba(255,255,255,.7);font-size:12.5px;padding:7px 24px;display:flex;justify-content:space-between;align-items:center;}
        .topbar a{color:rgba(255,255,255,.7);text-decoration:none;margin-left:16px;transition:color .2s;}
        .topbar a:hover{color:#FFC107;}
        header{background:rgba(13,71,161,0.95);padding:0 24px;border-bottom:3px solid #FFC107;}
        .hdr{max-width:1200px;margin:0 auto;display:flex;align-items:center;gap:16px;height:70px;}
        .logo{display:flex;align-items:center;gap:12px;text-decoration:none;cursor:pointer;}
        .lbox{width:48px;height:48px;background:#fff;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:24px;box-shadow:0 2px 8px rgba(0,0,0,.2);}
        .ltxt .l1{font-size:10px;font-weight:500;letter-spacing:1.5px;text-transform:uppercase;opacity:.8;color:#fff;}
        .ltxt .l2{font-size:18px;font-weight:800;color:#fff;line-height:1.1;}
        .ltxt .l3{font-size:10px;opacity:.7;color:#fff;font-style:italic;}
        .wrap{flex:1;display:flex;align-items:center;justify-content:center;padding:40px 24px;}
        .auth-box{background:#fff;border-radius:24px;box-shadow:0 20px 60px rgba(0,0,0,0.25);width:100%;max-width:480px;overflow:hidden;}
        .auth-tabs{display:flex;}
        .auth-tab{flex:1;padding:18px;text-align:center;font-size:15px;font-weight:700;cursor:pointer;border-bottom:3px solid #dde3ea;color:#607d8b;transition:all .2s;}
        .auth-tab.act{color:#1976D2;border-color:#1976D2;background:#f8fbff;}
        .auth-body{padding:32px;}
        .auth-body h2{font-size:22px;font-weight:800;margin-bottom:6px;color:#1a2b3c;}
        .auth-body .sub{font-size:13.5px;color:#607d8b;margin-bottom:24px;}
        .fgroup{margin-bottom:16px;}
        .fgroup label{display:block;font-size:13px;font-weight:600;margin-bottom:7px;color:#1a2b3c;}
        .fgroup input,.fgroup select{width:100%;padding:12px 14px;border:2px solid #dde3ea;border-radius:10px;font-size:14px;font-family:inherit;outline:none;transition:border .2s;background:#fff;}
        .fgroup input:focus,.fgroup select:focus{border-color:#1976D2;}
        .fgroup input.is-error{border-color:#e74c3c;}
        .frow{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
        .err-box{background:#fdecea;color:#c0392b;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:16px;}
        .ok-box{background:#d4edda;color:#155724;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:16px;}
        .forgot{text-align:right;font-size:12.5px;color:#1976D2;cursor:pointer;margin-top:5px;}
        .auth-btn{width:100%;padding:14px;background:#1976D2;color:#fff;border:none;border-radius:12px;font-size:15px;font-weight:700;cursor:pointer;font-family:inherit;transition:background .2s;margin-top:4px;}
        .auth-btn:hover{background:#0d47a1;}
        .divider{text-align:center;font-size:13px;color:#bbb;margin:18px 0;position:relative;}
        .divider::before,.divider::after{content:'';position:absolute;top:50%;width:42%;height:1px;background:#eee;}
        .divider::before{left:0;}.divider::after{right:0;}
        .switch-link{text-align:center;font-size:13.5px;color:#607d8b;}
        .switch-link a{color:#1976D2;font-weight:700;cursor:pointer;text-decoration:none;}
        .switch-link a:hover{text-decoration:underline;}
        .class-info{background:#e3f2fd;border-radius:10px;padding:12px 14px;margin-bottom:16px;font-size:13px;line-height:1.8;display:none;}
        footer{background:rgba(0,0,0,0.3);padding:14px 24px;text-align:center;font-size:12px;color:rgba(255,255,255,.4);}
    </style>
</head>
<body>

<div class="topbar">
    <span>📚 Chào mừng đến Thư Viện – Tạ Quang Bửu</span>
    <div>
        <a href="{{ route('user.home') }}">Trang chủ</a>
        <a href="#">Tài nguyên số</a>
        <a href="#">Tra cứu trực tuyến</a>
    </div>
</div>

<header>
    <div class="hdr">
        <a class="logo" href="{{ route('user.home') }}">
            <div class="lbox">📖</div>
            <div class="ltxt">
                <div class="l1">Trường Cao Đẳng</div>
                <div class="l2">Thư Viện</div>
                <div class="l3">Tạ Quang Bửu</div>
            </div>
        </a>
    </div>
</header>

<div class="wrap">
    <div class="auth-box">

        <div class="auth-tabs">
            <div class="auth-tab act" id="tab-login" onclick="switchTab('login')">Đăng nhập</div>
            <div class="auth-tab" id="tab-register" onclick="switchTab('register')">Đăng ký</div>
        </div>

        {{-- ĐĂNG NHẬP --}}
        <div id="form-login" class="auth-body">
            <h2>Chào mừng trở lại 👋</h2>
            <p class="sub">Đăng nhập để quản lý sách và lịch sử mượn của bạn.</p>

            @if($errors->has('login'))
                <div class="err-box">❌ {{ $errors->first('login') }}</div>
            @endif
            @if(session('success'))
                <div class="ok-box">✅ {{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('user.login.post') }}">
                @csrf
                <div class="fgroup">
                    <label>Email</label>
                    <input type="text" name="email" value="{{ old('email') }}"
                           placeholder="Nhập email..."
                           class="{{ $errors->has('email') ? 'is-error' : '' }}">
                    @error('email')<small style="color:#e74c3c;font-size:12px">{{ $message }}</small>@enderror
                </div>
                <div class="fgroup">
                    <label>Mật khẩu</label>
                    <input type="password" name="password" placeholder="Nhập mật khẩu..."
                           class="{{ $errors->has('password') ? 'is-error' : '' }}">
                    @error('password')<small style="color:#e74c3c;font-size:12px">{{ $message }}</small>@enderror
                    <div class="forgot">Quên mật khẩu?</div>
                </div>
                <button type="submit" class="auth-btn">Đăng nhập</button>
            </form>

            <div class="divider">hoặc</div>
            <div class="switch-link">
                Chưa có tài khoản? <a onclick="switchTab('register')">Đăng ký ngay</a>
            </div>
        </div>

        {{-- ĐĂNG KÝ --}}
        <div id="form-register" class="auth-body" style="display:none">
            <h2>Tạo tài khoản mới 🎓</h2>
            <p class="sub">Điền thông tin để đăng ký tài khoản thư viện.</p>

            <form method="POST" action="{{ route('user.register.post') }}">
                @csrf

                {{-- Họ tên --}}
                <div class="fgroup">
                    <label>Họ và tên</label>
                    <input type="text" name="Name" value="{{ old('Name') }}"
                           placeholder="Nguyễn Văn A..."
                           class="{{ $errors->has('Name') ? 'is-error' : '' }}">
                    @error('Name')<small style="color:#e74c3c;font-size:12px">{{ $message }}</small>@enderror
                </div>

                {{-- Email --}}
                <div class="fgroup">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="example@gmail.com"
                           class="{{ $errors->has('email') ? 'is-error' : '' }}">
                    @error('email')<small style="color:#e74c3c;font-size:12px">{{ $message }}</small>@enderror
                </div>

                {{-- SĐT + Giới tính --}}
                <div class="frow">
                    <div class="fgroup">
                        <label>Số điện thoại</label>
                        <input type="tel" name="Phone" value="{{ old('Phone') }}"
                               placeholder="0912 345 678">
                    </div>
                    <div class="fgroup">
                        <label>Giới tính</label>
                        <select name="gender">
                            <option value="">-- Chọn --</option>
                            <option value="Nam"  {{ old('gender')=='Nam'  ? 'selected':'' }}>Nam</option>
                            <option value="Nữ"   {{ old('gender')=='Nữ'   ? 'selected':'' }}>Nữ</option>
                            <option value="Khác" {{ old('gender')=='Khác' ? 'selected':'' }}>Khác</option>
                        </select>
                    </div>
                </div>
                {{-- Ngày sinh + Quê quán --}}
                <div class="frow">
                    <div class="fgroup">
                        <label>Ngày sinh</label>
                        <input type="date" name="DateOfBirth" value="{{ old('DateOfBirth') }}">
                    </div>
                    <div class="fgroup">
                        <label>Quê quán</label>
                        <input type="text" name="hometown" value="{{ old('hometown') }}"
                               placeholder="Nhập quê quán...">
                    </div>
                </div>

                {{-- Địa chỉ --}}
                <div class="fgroup">
                    <label>Địa chỉ</label>
                    <input type="text" name="Address" value="{{ old('Address') }}"
                           placeholder="Nhập địa chỉ...">
                </div>

                {{-- Chọn Lớp --}}
                <div class="fgroup">
                    <label>Lớp học</label>
                    <select name="classID" id="classSelect" onchange="showClassInfo(this)">
                        <option value="">-- Chọn lớp --</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->classID }}"
                                    data-major="{{ $class->MajorName ?? '---' }}"
                                    data-major-id="{{ $class->MajorID ?? '' }}"
                                    data-year="{{ $class->year_start ?? '' }} – {{ $class->year_end ?? '' }}"
                                {{ old('classID') == $class->classID ? 'selected' : '' }}>
                                {{ $class->className }}
                                @if($class->Course)({{ $class->Course }})@endif
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Thông tin lớp tự hiện --}}
                <div id="classInfo" class="class-info">
                    <div>📚 Ngành: <strong id="infoMajor"></strong></div>
                    <div>📅 Năm học: <strong id="infoYear"></strong></div>
                </div>

                {{-- Hidden MajorID --}}
                <input type="hidden" name="MajorID" id="hiddenMajorID" value="{{ old('MajorID') }}">

                {{-- Mật khẩu --}}
                <div class="fgroup">
                    <label>Mật khẩu</label>
                    <input type="password" name="password" placeholder="Tối thiểu 6 ký tự..."
                           class="{{ $errors->has('password') ? 'is-error' : '' }}">
                    @error('password')<small style="color:#e74c3c;font-size:12px">{{ $message }}</small>@enderror
                </div>

                {{-- Xác nhận mật khẩu --}}
                <div class="fgroup">
                    <label>Xác nhận mật khẩu</label>
                    <input type="password" name="password_confirmation"
                           placeholder="Nhập lại mật khẩu...">
                </div>

                <button type="submit" class="auth-btn">Đăng ký</button>
            </form>

            <div class="divider">hoặc</div>
            <div class="switch-link">
                Đã có tài khoản? <a onclick="switchTab('login')">Đăng nhập</a>
            </div>
        </div>

    </div>
</div>

<footer>© 2026 Thư Viện Tạ Quang Bửu. Bản quyền thuộc về nhà trường.</footer>

<script>
    function switchTab(tab) {
        document.getElementById('form-login').style.display    = tab === 'login'    ? 'block' : 'none';
        document.getElementById('form-register').style.display = tab === 'register' ? 'block' : 'none';
        document.getElementById('tab-login').classList.toggle('act',    tab === 'login');
        document.getElementById('tab-register').classList.toggle('act', tab === 'register');
    }

    function showClassInfo(select) {
        const opt  = select.options[select.selectedIndex];
        const info = document.getElementById('classInfo');
        if (select.value) {
            document.getElementById('infoMajor').textContent = opt.dataset.major   || '---';
            document.getElementById('infoYear').textContent  = opt.dataset.year    || '---';
            document.getElementById('hiddenMajorID').value   = opt.dataset.majorId || '';
            info.style.display = 'block';
        } else {
            info.style.display = 'none';
            document.getElementById('hiddenMajorID').value = '';
        }
    }

    window.addEventListener('load', function() {
        const sel = document.getElementById('classSelect');
        if (sel && sel.value) showClassInfo(sel);
    });

    @if(old('Name') || $errors->has('Name') || (old('email') && !$errors->has('login')))
    switchTab('register');
    @endif

    @if(session('open_register'))
    switchTab('register');
    @endif
</script>
</body>
</html>
