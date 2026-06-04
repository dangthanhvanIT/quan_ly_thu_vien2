<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ – Thư Viện Tạ Quang Bửu</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{
            --bd:#0d47a1;--bm:#1976D2;--bl:#42a5f5;
            --sky:#e3f2fd;--acc:#FFC107;
            --dark:#0d1b2a;--navy:#102a43;
            --gl:#f0f4f8;--gm:#dde3ea;--gt:#607d8b;--text:#1a2b3c;
            --sh:0 4px 24px rgba(21,101,192,.10);
        }
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Be Vietnam Pro',sans-serif;color:var(--text);background:#f0f4f8;}
        .w{max-width:1200px;margin:0 auto;padding:0 24px;}

        /* TOPBAR */
        .topbar{background:var(--dark);color:rgba(255,255,255,.7);font-size:12.5px;padding:7px 0;}
        .topbar .w{display:flex;justify-content:space-between;align-items:center;}
        .topbar a{color:rgba(255,255,255,.7);text-decoration:none;margin-left:18px;}
        .topbar a:hover{color:var(--acc);}
        .lbtn{background:none;border:1px solid rgba(255,255,255,.3);color:rgba(255,255,255,.7);padding:2px 10px;border-radius:4px;font-size:11.5px;cursor:pointer;font-family:inherit;margin-left:6px;}
        .lbtn.act{background:var(--acc);border-color:var(--acc);color:var(--dark);}

        /* HEADER */
        header{background:linear-gradient(90deg,var(--bd),var(--bm));position:sticky;top:0;z-index:100;box-shadow:0 2px 20px rgba(13,71,161,.4);}
        .hdr{display:flex;align-items:center;gap:20px;height:74px;}
        .logo{display:flex;align-items:center;gap:13px;text-decoration:none;}
        .lbox{width:52px;height:52px;background:#fff;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:900;color:var(--bd);box-shadow:0 2px 10px rgba(0,0,0,.2);}
        .ltxt .l1{font-size:10px;font-weight:500;letter-spacing:1.8px;text-transform:uppercase;opacity:.8;color:#fff;}
        .ltxt .l2{font-size:20px;font-weight:800;color:#fff;line-height:1.1;}
        .ltxt .l3{font-size:10.5px;opacity:.7;color:#fff;font-style:italic;}
        .hdiv{width:1px;height:38px;background:rgba(255,255,255,.25);}
        .hs{flex:1;display:flex;max-width:500px;background:rgba(255,255,255,.15);border-radius:10px;overflow:hidden;border:1px solid rgba(255,255,255,.25);}
        .hs input{flex:1;background:none;border:none;outline:none;color:#fff;padding:10px 14px;font-size:13.5px;font-family:inherit;}
        .hs input::placeholder{color:rgba(255,255,255,.5);}
        .hs button{background:var(--acc);border:none;padding:0 18px;color:var(--dark);font-weight:700;font-size:13px;cursor:pointer;font-family:inherit;}
        .hact{display:flex;align-items:center;gap:10px;margin-left:auto;}
        .notif{width:38px;height:38px;border-radius:50%;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);color:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;position:relative;font-size:18px;}
        .badge-dot{position:absolute;top:5px;right:5px;width:9px;height:9px;background:var(--acc);border-radius:50%;border:2px solid var(--bm);}
        .ubtn{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);border-radius:24px;padding:5px 14px 5px 5px;color:#fff;text-decoration:none;}
        .av{width:30px;height:30px;border-radius:50%;background:var(--acc);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;color:var(--dark);}
        .uname{font-size:13px;font-weight:600;}

        /* NAVBAR */
        nav{background:var(--bd);border-bottom:3px solid var(--acc);}
        .nav{display:flex;}
        .nav a{color:rgba(255,255,255,.82);text-decoration:none;padding:13px 16px;font-size:13px;font-weight:600;letter-spacing:.4px;text-transform:uppercase;transition:all .2s;position:relative;}
        .nav a::after{content:'';position:absolute;bottom:-3px;left:50%;right:50%;height:3px;background:var(--acc);transition:all .25s;}
        .nav a:hover,.nav a.act{color:#fff;background:rgba(255,255,255,.08);}
        .nav a:hover::after,.nav a.act::after{left:0;right:0;}

        /* HERO BANNER */
        .page-hero{background:linear-gradient(135deg,var(--bd),var(--bm));padding:48px 0 36px;text-align:center;margin-bottom:36px;}
        .page-hero h1{color:#fff;font-size:32px;font-weight:800;margin-bottom:8px;}
        .page-hero p{color:rgba(255,255,255,.75);font-size:15px;}
        .breadcrumb{display:flex;align-items:center;justify-content:center;gap:8px;margin-top:16px;font-size:13px;}
        .breadcrumb a{color:rgba(255,255,255,.7);text-decoration:none;}
        .breadcrumb a:hover{color:var(--acc);}
        .breadcrumb span{color:rgba(255,255,255,.5);}

        /* LAYOUT */
        .contact-wrap{max-width:1100px;margin:0 auto 60px;padding:0 24px;}

        /* Grid 2 cột: trái thông tin, phải bản đồ */
        .contact-grid{display:grid;grid-template-columns:1fr 1.2fr;gap:28px;align-items:start;}

        /* CARDS */
        .cbox{background:#fff;border-radius:16px;padding:28px;box-shadow:var(--sh);margin-bottom:24px;}
        .cbox h3{font-size:16px;font-weight:800;margin-bottom:20px;padding-bottom:12px;border-bottom:2px solid var(--sky);display:flex;align-items:center;gap:8px;}
        .cbox h3 span{color:var(--bm);}

        /* THÔNG TIN LIÊN HỆ */
        .info-item{display:flex;align-items:flex-start;gap:14px;padding:12px 0;border-bottom:1px solid var(--gl);}
        .info-item:last-child{border-bottom:none;}
        .info-icon{width:40px;height:40px;border-radius:10px;background:var(--sky);display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
        .info-label{font-size:12px;font-weight:700;color:var(--gt);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;}
        .info-val{font-size:14px;font-weight:600;color:var(--text);}
        .info-val a{color:var(--bm);text-decoration:none;}
        .info-val a:hover{text-decoration:underline;}

        /* GIỜ MỞ CỬA */
        .hours-row{display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--gl);font-size:14px;}
        .hours-row:last-child{border-bottom:none;}
        .hours-day{font-weight:600;}
        .hours-time{color:var(--gt);}
        .hours-time.closed{color:#e53935;font-weight:600;}
        .badge-open{display:inline-block;background:#e8f5e9;color:#2e7d32;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;margin-left:8px;}

        /* BỘ PHẬN */
        .dept-item{padding:12px 14px;border-radius:10px;background:var(--gl);margin-bottom:10px;}
        .dept-name{font-size:14px;font-weight:700;margin-bottom:4px;}
        .dept-info{font-size:13px;color:var(--gt);display:flex;flex-wrap:wrap;gap:12px;}
        .dept-info span{display:flex;align-items:center;gap:4px;}

        /* MAP */
        .map-wrap{border-radius:16px;overflow:hidden;box-shadow:var(--sh);margin-bottom:24px;}
        .map-wrap iframe{display:block;width:100%;height:420px;border:0;}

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

        @media(max-width:768px){
            .contact-grid{grid-template-columns:1fr;}
            .fin{grid-template-columns:1fr;}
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
                    <div class="av">{{ strtoupper(substr(Session::get('user')['name'],0,2)) }}</div>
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
        <a href="{{ route('user.search') }}">🔍 Tìm kiếm</a>
        <a href="{{ route('user.services') }}">📦 Dịch vụ</a>
        <a href="{{ route('user.news') }}">📰 Tin tức</a>
        <a href="{{ route('user.history') }}">📅 Lịch sử</a>
        <a href="{{ route('user.help') }}">❓ Trợ giúp</a>
        <a href="{{ route('user.contact') }}" class="act">📞 Liên hệ</a>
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

{{-- HERO --}}
<div class="page-hero">
    <h1>📞 Liên hệ với chúng tôi</h1>
    <p>Chúng tôi luôn sẵn sàng hỗ trợ bạn trong giờ làm việc</p>
    <div class="breadcrumb">
        <a href="{{ route('user.home') }}">Trang chủ</a>
        <span>›</span>
        <span style="color:#fff;">Liên hệ</span>
    </div>
</div>

{{-- NỘI DUNG --}}
<div class="contact-wrap">

    <div class="contact-grid">

        {{-- CỘT TRÁI: thông tin + giờ + bộ phận --}}
        <div>
            {{-- THÔNG TIN LIÊN HỆ --}}
            <div class="cbox">
                <h3>📍 Thông tin <span>liên hệ</span></h3>
                <div class="info-item">
                    <div class="info-icon">📍</div>
                    <div>
                        <div class="info-label">Địa chỉ</div>
                        <div class="info-val">Tòa A17, Số 17 Tạ Quang Bửu,<br>Phường Bách Khoa, Quận Hai Bà Trưng, Hà Nội</div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">📞</div>
                    <div>
                        <div class="info-label">Điện thoại</div>
                        <div class="info-val">
                            <a href="tel:02438692243">(84-24) 3869 2243</a>
                        </div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">✉️</div>
                    <div>
                        <div class="info-label">Email</div>
                        <div class="info-val">
                            <a href="mailto:thuvien@taquangbuu.edu.vn">thuvien@taquangbuu.edu.vn</a>
                        </div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon">🌐</div>
                    <div>
                        <div class="info-label">Website</div>
                        <div class="info-val">
                            <a href="{{ route('user.home') }}">library.taquangbuu.edu.vn</a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- GIỜ MỞ CỬA --}}
            <div class="cbox">
                <h3>⏰ Giờ <span>mở cửa</span></h3>
                @php
                    $now   = \Carbon\Carbon::now('Asia/Ho_Chi_Minh');
                    $mins  = $now->hour * 60 + $now->minute;
                    $thu   = $now->dayOfWeek; // 1=T2 … 6=T7, 0=CN

                    // T2–T7 cùng khung giờ: 07:30–18:00
                    $moT2T7 = ($thu >= 1 && $thu <= 6)
                               && ($mins >= 450 && $mins < 1080);
                @endphp

                <div class="hours-row">
                    <span class="hours-day">Thứ 2 – Thứ 7</span>
                    <span class="hours-time">07:30 – 18:00
                        @if($moT2T7)
                            <span style="background:green;color:white;padding:2px 8px;border-radius:4px;font-size:12px;">Mở cửa</span>
                        @else
                            <span style="background:red;color:white;padding:2px 8px;border-radius:4px;font-size:12px;">Đóng cửa</span>
                        @endif
                    </span>
                </div>
                <div class="hours-row">
                    <span class="hours-day">Chủ nhật</span>
                    <span class="hours-time" style="color:red;">Nghỉ</span>
                </div>
                <div class="hours-row">
                    <span class="hours-day">Ngày lễ, Tết</span>
                    <span class="hours-time" style="color:red;">Nghỉ</span>
                </div>
            </div>

            {{-- CÁC BỘ PHẬN --}}
            <div class="cbox">
                <h3>🏢 Các bộ <span>phận</span></h3>
                <div class="dept-item">
                    <div class="dept-name">📋 Bộ phận Văn phòng</div>
                    <div class="dept-info">
                        <span>📍 Phòng 101 – Tòa A17</span>
                        <span>📞 (84-24) 3869 2243</span>
                    </div>
                </div>
                <div class="dept-item">
                    <div class="dept-name">📚 Phòng mượn sách</div>
                    <div class="dept-info">
                        <span>📍 Phòng 102 – Tòa A17</span>
                        <span>📞 (84-24) 3868 0493</span>
                    </div>
                </div>
                <div class="dept-item">
                    <div class="dept-name">🖥️ Phòng đọc & tra cứu</div>
                    <div class="dept-info">
                        <span>📍 Phòng 201 – Tòa A17</span>
                        <span>📞 (84-24) 2215 3287</span>
                    </div>
                </div>
                <div class="dept-item">
                    <div class="dept-name">💻 Bộ phận Quản trị hệ thống</div>
                    <div class="dept-info">
                        <span>📍 Phòng 301 – Tòa A17</span>
                        <span>✉️ it@taquangbuu.edu.vn</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- CỘT PHẢI: chỉ bản đồ --}}
        <div>
            <div class="map-wrap">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.651013560399!2d105.84143507496615!3d21.004454880628813!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ac44da7ef5ab%3A0xb91ae1a56040bdb4!2zVGjGsCBWaeG7h24gVOG6oSBRdWFuZyBC4butdQ!5e0!3m2!1svi!2svn!4v1716000000000!5m2!1svi!2svn"
                    width="100%"
                    height="420"
                    style="border:0;display:block;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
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
                <p><span class="ic">📍</span>Tòa A17, Số 17 Tạ Quang Bửu, Hà Nội</p>
                <p><span class="ic">📞</span>(84-24) 3869 2243</p>
                <p><span class="ic">✉️</span>thuvien@taquangbuu.edu.vn</p>
                <p><span class="ic">🕐</span>T2–T7: 07:30–18:00</p>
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
    document.querySelectorAll('.lbtn').forEach(b => {
        b.addEventListener('click', () => {
            document.querySelectorAll('.lbtn').forEach(x => x.classList.remove('act'));
            b.classList.add('act');
        });
    });
</script>
</body>
</html>
