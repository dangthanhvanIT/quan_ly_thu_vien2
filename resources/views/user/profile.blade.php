<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ sơ cá nhân – Thư Viện Tạ Quang Bửu</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root{
            --blue:#1565C0;--bd:#0d47a1;--bm:#1976D2;--bl:#42a5f5;
            --sky:#e3f2fd;--acc:#FFC107;--acl:#FFD54F;
            --dark:#0d1b2a;--navy:#102a43;
            --gl:#f0f4f8;--gm:#dde3ea;--gt:#607d8b;--text:#1a2b3c;
            --sh:0 4px 24px rgba(21,101,192,.10);--shl:0 12px 40px rgba(21,101,192,.18);
            --r:12px;--rl:20px;
        }
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Be Vietnam Pro',sans-serif;color:var(--text);background:#f0f4f8;overflow-x:hidden;}
        .w{max-width:1200px;margin:0 auto;padding:0 24px;}
        .topbar{background:var(--dark);color:rgba(255,255,255,.7);font-size:12.5px;padding:7px 0;}
        .topbar .w{display:flex;justify-content:space-between;align-items:center;}
        .topbar a{color:rgba(255,255,255,.7);text-decoration:none;margin-left:18px;transition:color .2s;}
        .topbar a:hover{color:var(--acc);}
        .lbtn{background:none;border:1px solid rgba(255,255,255,.3);color:rgba(255,255,255,.7);padding:2px 10px;border-radius:4px;font-size:11.5px;cursor:pointer;font-family:inherit;margin-left:6px;transition:all .2s;}
        .lbtn:hover,.lbtn.act{background:var(--acc);border-color:var(--acc);color:var(--dark);}
        header{background:linear-gradient(90deg,var(--bd) 0%,var(--bm) 100%);position:sticky;top:0;z-index:100;box-shadow:0 2px 20px rgba(13,71,161,.4);}
        .hdr{display:flex;align-items:center;gap:20px;height:74px;}
        .logo{display:flex;align-items:center;gap:13px;text-decoration:none;flex-shrink:0;}
        .lbox{width:52px;height:52px;background:#fff;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:900;color:var(--bd);box-shadow:0 2px 10px rgba(0,0,0,.2);flex-shrink:0;}
        .ltxt{color:#fff;}
        .ltxt .l1{font-size:10px;font-weight:500;letter-spacing:1.8px;text-transform:uppercase;opacity:.8;}
        .ltxt .l2{font-size:20px;font-weight:800;letter-spacing:.5px;text-transform:uppercase;line-height:1.1;}
        .ltxt .l3{font-size:10.5px;opacity:.7;font-style:italic;}
        .hdiv{width:1px;height:38px;background:rgba(255,255,255,.25);}
        .hs{flex:1;display:flex;max-width:500px;background:rgba(255,255,255,.15);border-radius:10px;overflow:hidden;border:1px solid rgba(255,255,255,.25);}
        .hs input{flex:1;background:none;border:none;outline:none;color:#fff;padding:10px 14px;font-size:13.5px;font-family:inherit;}
        .hs input::placeholder{color:rgba(255,255,255,.5);}
        .hs button{background:var(--acc);border:none;padding:0 18px;color:var(--dark);font-weight:700;font-size:13px;cursor:pointer;font-family:inherit;}
        .hact{display:flex;align-items:center;gap:10px;margin-left:auto;}
        .notif{width:38px;height:38px;border-radius:50%;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);color:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;position:relative;font-size:18px;}
        .badge-dot{position:absolute;top:5px;right:5px;width:9px;height:9px;background:var(--acc);border-radius:50%;border:2px solid var(--bm);}
        .ubtn{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);border-radius:24px;padding:5px 14px 5px 5px;cursor:pointer;color:#fff;text-decoration:none;}
        .av{width:30px;height:30px;border-radius:50%;background:var(--acc);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;color:var(--dark);}
        .uname{font-size:13px;font-weight:600;}
        nav{background:var(--bd);border-bottom:3px solid var(--acc);}
        .nav{display:flex;}
        .nav a{color:rgba(255,255,255,.82);text-decoration:none;padding:13px 16px;font-size:13px;font-weight:600;letter-spacing:.4px;text-transform:uppercase;transition:all .2s;position:relative;}
        .nav a::after{content:'';position:absolute;bottom:-3px;left:50%;right:50%;height:3px;background:var(--acc);transition:all .25s;}
        .nav a:hover,.nav a.act{color:#fff;background:rgba(255,255,255,.08);}
        .nav a:hover::after,.nav a.act::after{left:0;right:0;}

        /* ===== PROFILE ===== */
        .profile-wrap{max-width:900px;margin:40px auto;padding:0 24px 60px;}
        .profile-hero{background:linear-gradient(135deg,var(--bd),var(--bm));border-radius:20px;padding:36px;display:flex;align-items:center;gap:28px;margin-bottom:28px;box-shadow:var(--shl);}
        .profile-av{width:90px;height:90px;border-radius:50%;background:var(--acc);display:flex;align-items:center;justify-content:center;font-size:36px;font-weight:900;color:var(--dark);flex-shrink:0;border:4px solid rgba(255,255,255,.3);}
        .profile-info h2{color:#fff;font-size:22px;font-weight:800;margin-bottom:4px;}
        .profile-info p{color:rgba(255,255,255,.7);font-size:13px;margin-bottom:12px;}
        .profile-stats{display:flex;gap:20px;}
        .pstat{text-align:center;background:rgba(255,255,255,.12);border-radius:12px;padding:10px 18px;}
        .pstat .n{font-size:22px;font-weight:800;color:var(--acc);}
        .pstat .l{font-size:11px;color:rgba(255,255,255,.6);margin-top:2px;}
        .pbox{background:#fff;border-radius:16px;padding:28px;margin-bottom:20px;box-shadow:var(--sh);}
        .pbox h3{font-size:16px;font-weight:800;margin-bottom:20px;padding-bottom:12px;border-bottom:2px solid var(--sky);}
        .pbox h3 span{color:var(--bm);}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
        .form-group{display:flex;flex-direction:column;gap:6px;}
        .form-group.full{grid-column:1/-1;}
        .form-group label{font-size:12px;font-weight:700;color:var(--gt);text-transform:uppercase;letter-spacing:.5px;}
        .form-group input,
        .form-group select,
        .form-group textarea{
            padding:10px 14px;border:2px solid var(--gm);border-radius:10px;
            font-size:14px;font-family:inherit;color:var(--text);
            transition:border .2s, background .2s;background:var(--gl);
        }
        /* Trạng thái xem – readonly */
        .form-group input[readonly],
        .form-group select:disabled{
            background:var(--gl);color:var(--text);
            cursor:default;border-color:var(--gm);
        }
        /* Trạng thái chỉnh sửa */
        .form-group input.editing,
        .form-group select.editing{
            background:#fff;border-color:var(--bm);cursor:text;
        }
        .form-group input.editing:focus,
        .form-group select.editing:focus{outline:none;border-color:var(--bd);box-shadow:0 0 0 3px rgba(25,118,210,.12);}
        /* Email luôn readonly */
        .form-group input[readonly].no-edit{background:var(--gl);color:var(--gt);cursor:not-allowed;}

        .btn-row{display:flex;align-items:center;gap:12px;margin-top:14px;flex-wrap:wrap;}
        .save-btn{background:var(--bm);color:#fff;border:none;padding:11px 24px;border-radius:10px;font-size:14px;font-weight:700;cursor:pointer;font-family:inherit;transition:background .2s;}
        .save-btn:hover{background:var(--bd);}
        .cancel-btn{background:#fff;color:var(--gt);border:2px solid var(--gm);padding:11px 24px;border-radius:10px;font-size:14px;font-weight:700;cursor:pointer;font-family:inherit;transition:all .2s;}
        .cancel-btn:hover{border-color:var(--gt);color:var(--text);}
        .edit-btn{background:#e3f2fd;color:var(--bd);border:2px solid #90caf9;padding:11px 24px;border-radius:10px;font-size:14px;font-weight:700;cursor:pointer;font-family:inherit;transition:all .2s;}
        .edit-btn:hover{background:#bbdefb;}

        /* Thông báo */
        .alert-success{background:#d4edda;color:#155724;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-weight:600;}
        .alert-error{background:#fee2e2;color:#b91c1c;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-weight:600;}

        /* Khung quên mật khẩu */
        .forgot-box{
            display:none;margin-top:20px;padding:20px;
            background:var(--sky);border-radius:12px;
            border:1px solid #90caf9;
        }
        .forgot-box p.title{font-size:14px;font-weight:700;margin-bottom:6px;}
        .forgot-box p.sub{font-size:13px;color:var(--gt);margin-bottom:14px;line-height:1.6;}
        .forgot-box .forgot-row{display:flex;gap:10px;flex-wrap:wrap;}
        .forgot-box input[type=email]{
            flex:1;padding:10px 14px;border:2px solid #90caf9;
            border-radius:10px;font-size:14px;font-family:inherit;
            background:#fff;min-width:200px;
        }
        .forgot-box input[type=email]:focus{outline:none;border-color:var(--bm);}
        .forgot-link{
            background:none;border:none;color:var(--bm);
            font-size:13px;font-family:inherit;cursor:pointer;
            text-decoration:underline;text-underline-offset:2px;
            padding:0;
        }
        .forgot-link:hover{color:var(--bd);}

        /* FOOTER */
        .ftop{background:var(--navy);padding:52px 24px 36px;border-top:4px solid var(--bl);}
        .fin{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:2fr 1fr 1fr 1.5fr;gap:44px;}
        .fb p{color:rgba(255,255,255,.5);font-size:13px;line-height:1.75;margin-top:14px;max-width:270px;}
        .socs{display:flex;gap:10px;margin-top:18px;}
        .soc{width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.65);font-size:15px;text-decoration:none;border:1px solid rgba(255,255,255,.1);}
        .fc h4{color:#fff;font-size:13.5px;font-weight:700;margin-bottom:14px;padding-bottom:8px;border-bottom:1px solid rgba(255,255,255,.1);}
        .fc ul{list-style:none;}
        .fc ul li{margin-bottom:9px;}
        .fc ul li a{color:rgba(255,255,255,.5);text-decoration:none;font-size:13px;display:flex;align-items:center;gap:7px;}
        .fc ul li a::before{content:'›';color:var(--bl);font-size:16px;line-height:1;}
        .fc ul li a:hover{color:var(--bl);}
        .fct p{color:rgba(255,255,255,.52);font-size:13px;line-height:1.8;margin-bottom:7px;display:flex;align-items:flex-start;gap:8px;}
        .fct p .ic{color:var(--acc);flex-shrink:0;}
        .fbot{background:#080f1a;padding:16px 24px;}
        .fbot-in{max-width:1200px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;}
        .fcp{color:rgba(255,255,255,.38);font-size:12.5px;}
        .fls{display:flex;gap:20px;}
        .fls a{color:rgba(255,255,255,.38);font-size:12.5px;text-decoration:none;}

        @media(max-width:640px){
            .form-grid{grid-template-columns:1fr;}
            .profile-stats{flex-wrap:wrap;}
            .fin{grid-template-columns:1fr;}
            .profile-hero{flex-direction:column;text-align:center;}
            .profile-stats{justify-content:center;}
        }
    </style>
</head>
<body>

{{-- TOPBAR --}}
<div class="topbar">
    <div class="w">
        <span>📚 Chào mừng đến Thư Viện – Tạ Quang Bửu</span>
        <div style="display:flex;align-items:center;">
            <a href="{{ route('user.home') }}">Cổng thông tin</a>
            <a href="#">Tài nguyên số</a>
            <a href="#">Tra cứu trực tuyến</a>
            <button class="lbtn act">🇻🇳 VI</button>
            <button class="lbtn">🇬🇧 EN</button>
        </div>
    </div>
</div>

{{-- HEADER --}}
<header>
    <div class="w hdr">
        <a class="logo" href="{{ route('user.home') }}">
            <div class="lbox">📖</div>
            <div class="ltxt">
                <div class="l1">Trường Cao Đẳng</div>
                <div class="l2">Thư Viện</div>
                <div class="l3">Tạ Quang Bửu</div>
            </div>
        </a>
        <div class="hdiv"></div>
        <form method="GET" action="{{ route('user.search') }}" style="flex:1;max-width:500px;">
            <div class="hs" style="width:100%">
                <input type="text" name="keyword" placeholder="Tìm sách, tác giả, ISBN…">
                <button type="submit">🔍 Tìm</button>
            </div>
        </form>
        <div class="hact">
            <div class="notif">🔔<div class="badge-dot"></div></div>
            @if(Session::get('user'))
                <a class="ubtn" href="{{ route('user.profile') }}">
                    <div class="av">{{ strtoupper(substr(Session::get('user')['name'], 0, 2)) }}</div>
                    <span class="uname">{{ Session::get('user')['name'] }}</span>
                </a>
            @else
                <a class="ubtn" href="{{ route('user.login') }}">
                    <div class="av">👤</div>
                    <span class="uname">Đăng nhập</span>
                </a>
            @endif
        </div>
    </div>
</header>

{{-- NAVBAR --}}
<nav>
    <div class="w nav">
        <a href="{{ route('user.home') }}">🏠 Trang chủ</a>
        <<a href="{{ route('user.search') }}">🔍 Tìm kiếm</a>
        <a href="{{ route('user.services') }}">📦 Dịch vụ</a>
        <a href="{{ route('user.news') }}">📰 Tin tức</a>
        <a href="{{ route('user.history') }}">📅 Lịch sử</a>
        <a href="{{ route('user.help') }}">❓ Trợ giúp</a>
        <a href="{{ route('user.contact') }}">📞 Liên hệ</a>
        @if(Session::get('user'))
            <form method="POST" action="{{ route('user.logout') }}" style="display:inline;margin-left:auto">
                @csrf
                <button type="submit" style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.3);color:#fff;padding:13px 16px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;text-transform:uppercase;letter-spacing:.4px;">
                    🚪 Đăng xuất
                </button>
            </form>
        @else
            <a href="{{ route('user.login') }}" style="margin-left:auto;background:var(--acc);color:var(--dark)!important;">
                🔑 Đăng nhập
            </a>
        @endif
    </div>
</nav>

{{-- NỘI DUNG --}}
<div class="profile-wrap">

    {{-- HERO --}}
    <div class="profile-hero">
        <div class="profile-av">
            {{ strtoupper(substr($reader->FullName ?? 'U', 0, 2)) }}
        </div>
        <div class="profile-info">
            <h2>{{ $reader->FullName ?? $account->Name }}</h2>
            <p>{{ $account->email }} • Mã độc giả: #{{ $reader->ReadID ?? '---' }}</p>
            <div class="profile-stats">
                <div class="pstat">
                    <div class="n">{{ $stats['dangMuon'] }}</div>
                    <div class="l">Đang mượn</div>
                </div>
                <div class="pstat">
                    <div class="n">{{ $stats['daTra'] }}</div>
                    <div class="l">Đã trả</div>
                </div>
                <div class="pstat" style="{{ $stats['quaHan'] > 0 ? 'background:rgba(198,40,40,.3)' : '' }}">
                    <div class="n" style="{{ $stats['quaHan'] > 0 ? 'color:#ff8a80' : '' }}">{{ $stats['quaHan'] }}</div>
                    <div class="l">Quá hạn</div>
                </div>
            </div>
        </div>
    </div>

    {{-- THÔNG BÁO --}}
    @if(session('success'))
        <div class="alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('password_success'))
        <div class="alert-success">✅ {{ session('password_success') }}</div>
    @endif
    @if(session('password_error'))
        <div class="alert-error">❌ {{ session('password_error') }}</div>
    @endif
    @if(session('forgot_success'))
        <div class="alert-success">📧 {{ session('forgot_success') }}</div>
    @endif
    @if(session('forgot_error'))
        <div class="alert-error">❌ {{ session('forgot_error') }}</div>
    @endif

    {{-- FORM THÔNG TIN CÁ NHÂN --}}
    <div class="pbox">
        <h3>👤 Thông tin <span>cá nhân</span></h3>
        <form method="POST" action="{{ route('user.profile.update') }}" id="infoForm">
            @csrf
            <div class="form-grid">

                <div class="form-group">
                    <label>Họ và tên</label>
                    <input type="text" name="FullName"
                           value="{{ $reader->FullName ?? '' }}"
                           required readonly class="view-field">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    {{-- Email luôn readonly, không cho sửa --}}
                    <input type="text" value="{{ $account->email }}" readonly class="no-edit">
                </div>

                <div class="form-group">
                    <label>Số điện thoại</label>
                    <input type="text" name="Phone"
                           value="{{ $reader->Phone ?? '' }}"
                           readonly class="view-field">
                </div>

                <div class="form-group">
                    <label>Ngày sinh</label>
                    <input type="date" name="DateOfBirth"
                           value="{{ $reader->DateOfBirth ?? '' }}"
                           readonly class="view-field">
                </div>

                <div class="form-group">
                    <label>Giới tính</label>
                    <select name="gender" disabled class="view-field">
                        <option value="">-- Chọn --</option>
                        <option value="Nam"  {{ ($reader->gender ?? '') == 'Nam'  ? 'selected' : '' }}>Nam</option>
                        <option value="Nữ"   {{ ($reader->gender ?? '') == 'Nữ'   ? 'selected' : '' }}>Nữ</option>
                        <option value="Khác" {{ ($reader->gender ?? '') == 'Khác' ? 'selected' : '' }}>Khác</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Quê quán</label>
                    <input type="text" name="hometown"
                           value="{{ $reader->hometown ?? '' }}"
                           readonly class="view-field">
                </div>

                <div class="form-group full">
                    <label>Địa chỉ</label>
                    <input type="text" name="Address"
                           value="{{ $reader->Address ?? '' }}"
                           readonly class="view-field">
                </div>

                <div class="form-group">
                    <label>Lớp</label>
                    {{-- Lớp do admin quản lý, không cho sửa --}}
                    <input type="text" value="{{ $reader->ClassName ?? '---' }}" readonly class="no-edit">
                </div>

                <div class="form-group">
                    <label>Ngành</label>
                    {{-- Ngành do admin quản lý, không cho sửa --}}
                    <input type="text" value="{{ $reader->MajorName ?? '---' }}" readonly class="no-edit">
                </div>

            </div>

            {{-- Nút Chỉnh sửa: hiện mặc định --}}
            <div class="btn-row" id="btn-view">
                <button type="button" class="edit-btn" onclick="enableEdit()">
                    ✏️ Chỉnh sửa thông tin
                </button>
            </div>

            {{-- Nút Lưu + Hủy: ẩn mặc định --}}
            <div class="btn-row" id="btn-edit" style="display:none;">
                <button type="submit" class="save-btn">💾 Lưu thay đổi</button>
                <button type="button" class="cancel-btn" onclick="cancelEdit()">✖ Hủy</button>
            </div>

        </form>
    </div>

    {{-- FORM ĐỔI MẬT KHẨU --}}
    <div class="pbox">
        <h3>🔐 Đổi <span>mật khẩu</span></h3>
        <form method="POST" action="{{ route('user.profile.password') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group full">
                    <label>Mật khẩu hiện tại</label>
                    <input type="password" name="current_password"
                           placeholder="Nhập mật khẩu hiện tại"
                           style="background:#fff;">
                </div>
                <div class="form-group">
                    <label>Mật khẩu mới</label>
                    <input type="password" name="new_password"
                           placeholder="Tối thiểu 6 ký tự"
                           style="background:#fff;">
                </div>
                <div class="form-group">
                    <label>Xác nhận mật khẩu mới</label>
                    <input type="password" name="new_password_confirmation"
                           placeholder="Nhập lại mật khẩu mới"
                           style="background:#fff;">
                </div>
            </div>

            <div class="btn-row">
                <button type="submit" class="save-btn" style="background:#455a64;">
                    🔐 Đổi mật khẩu
                </button>
                <button type="button" class="forgot-link" onclick="toggleForgot()">
                    ❓ Quên mật khẩu?
                </button>
            </div>
        </form>

        {{-- Khung quên mật khẩu (ẩn mặc định) --}}
        <div class="forgot-box" id="forgotBox">
            <p class="title">📧 Gửi email đặt lại mật khẩu</p>
            <p class="sub">
                Nhập email đã đăng ký. Hệ thống sẽ gửi liên kết đặt lại mật khẩu về hộp thư của bạn.
            </p>
            <form method="POST" action="{{ route('user.profile.forgot') }}">
                @csrf
                <div class="forgot-row">
                    <input type="email" name="email"
                           value="{{ $account->email }}"
                           placeholder="Nhập email của bạn">
                    <button type="submit" class="save-btn" style="margin-top:0; white-space:nowrap;">
                        📨 Gửi email
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

{{-- FOOTER --}}
<div style="height:1px;background:#dde3ea;"></div>
<footer>
    <div class="ftop">
        <div class="fin">
            <div class="fb">
                <div class="logo" style="margin-bottom:4px;">
                    <div class="lbox" style="background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.15);">📖</div>
                    <div class="ltxt">
                        <div class="l1">Trường Cao Đẳng</div>
                        <div class="l2">Thư Viện</div>
                        <div class="l3">Tạ Quang Bửu</div>
                    </div>
                </div>
                <p>Cung cấp dịch vụ thư viện hiện đại, hỗ trợ sinh viên tra cứu, mượn trả tài liệu.</p>
                <div class="socs">
                    <a class="soc" href="#">f</a>
                    <a class="soc" href="#">▶</a>
                    <a class="soc" href="#">✉</a>
                    <a class="soc" href="#">Z</a>
                </div>
            </div>
            <div class="fc">
                <h4>Dịch vụ</h4>
                <ul>
                    <li><a href="#">Mượn / trả sách</a></li>
                    <li><a href="#">Tài nguyên số</a></li>
                    <li><a href="#">Tra cứu tài liệu</a></li>
                </ul>
            </div>
            <div class="fc">
                <h4>Tài khoản</h4>
                <ul>
                    <li><a href="{{ route('user.login') }}">Đăng nhập</a></li>
                    <li><a href="{{ route('user.register') }}">Đăng ký</a></li>
                    <li><a href="{{ route('user.history') }}">Lịch sử mượn</a></li>
                    <li><a href="{{ route('user.profile') }}">Hồ sơ cá nhân</a></li>
                </ul>
            </div>
            <div class="fc fct">
                <h4>Liên hệ</h4>
                <p><span class="ic">📍</span>Địa chỉ Trường Cao Đẳng Tạ Quang Bửu</p>
                <p><span class="ic">📞</span>(+84) 0865 833 227</p>
                <p><span class="ic">✉️</span>thuvien@taquangbuu.edu.vn</p>
                <p><span class="ic">🕐</span>T2–T7: 7:30–18:00 | CN: Nghỉ</p>
            </div>
        </div>
    </div>
    <div class="fbot">
        <div class="fbot-in">
            <div class="fcp">© 2026 Thư Viện – Tạ Quang Bửu.</div>
            <div class="fls">
                <a href="#">Chính sách bảo mật</a>
                <a href="#">Điều khoản sử dụng</a>
            </div>
        </div>
    </div>
</footer>

<script>
    /* ===== LANGUAGE TOGGLE ===== */
    document.querySelectorAll('.lbtn').forEach(b => {
        b.addEventListener('click', () => {
            document.querySelectorAll('.lbtn').forEach(x => x.classList.remove('act'));
            b.classList.add('act');
        });
    });

    /* ===== THÔNG TIN CÁ NHÂN – CHẾ ĐỘ XEM / SỬA ===== */

    // Lưu giá trị gốc để Hủy có thể khôi phục
    const origValues = {};
    document.querySelectorAll('.view-field').forEach(el => {
        origValues[el.name || el.id] = el.tagName === 'SELECT' ? el.value : el.value;
    });

    function enableEdit() {
        document.querySelectorAll('.view-field').forEach(el => {
            if (el.tagName === 'SELECT') {
                el.removeAttribute('disabled');
            } else {
                el.removeAttribute('readonly');
            }
            el.classList.add('editing');
        });
        document.getElementById('btn-view').style.display = 'none';
        document.getElementById('btn-edit').style.display  = 'flex';
    }

    function cancelEdit() {
        // Khôi phục giá trị gốc
        document.querySelectorAll('.view-field').forEach(el => {
            const key = el.name || el.id;
            if (origValues[key] !== undefined) el.value = origValues[key];
            if (el.tagName === 'SELECT') {
                el.setAttribute('disabled', true);
            } else {
                el.setAttribute('readonly', true);
            }
            el.classList.remove('editing');
        });
        document.getElementById('btn-view').style.display = 'flex';
        document.getElementById('btn-edit').style.display  = 'none';
    }

    /* ===== QUÊN MẬT KHẨU – TOGGLE ===== */
    function toggleForgot() {
        const box = document.getElementById('forgotBox');
        if (box.style.display === 'none' || box.style.display === '') {
            box.style.display = 'block';
        } else {
            box.style.display = 'none';
        }
    }

    // Nếu có session forgot_success hoặc forgot_error thì tự mở khung quên mật khẩu
    @if(session('forgot_success') || session('forgot_error'))
    document.getElementById('forgotBox').style.display = 'block';
    @endif
</script>
</body>
</html>
