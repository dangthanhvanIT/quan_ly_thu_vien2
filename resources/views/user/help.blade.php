<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trợ giúp – Thư Viện Tạ Quang Bửu</title>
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

        .topbar{background:var(--dark);color:rgba(255,255,255,.7);font-size:12.5px;padding:7px 0;}
        .topbar .w{display:flex;justify-content:space-between;align-items:center;}
        .topbar a{color:rgba(255,255,255,.7);text-decoration:none;margin-left:18px;}
        .topbar a:hover{color:var(--acc);}
        .lbtn{background:none;border:1px solid rgba(255,255,255,.3);color:rgba(255,255,255,.7);padding:2px 10px;border-radius:4px;font-size:11.5px;cursor:pointer;font-family:inherit;margin-left:6px;}
        .lbtn.act{background:var(--acc);border-color:var(--acc);color:var(--dark);}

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

        nav{background:var(--bd);border-bottom:3px solid var(--acc);}
        .nav{display:flex;}
        .nav a{color:rgba(255,255,255,.82);text-decoration:none;padding:13px 16px;font-size:13px;font-weight:600;letter-spacing:.4px;text-transform:uppercase;transition:all .2s;position:relative;}
        .nav a::after{content:'';position:absolute;bottom:-3px;left:50%;right:50%;height:3px;background:var(--acc);transition:all .25s;}
        .nav a:hover,.nav a.act{color:#fff;background:rgba(255,255,255,.08);}
        .nav a:hover::after,.nav a.act::after{left:0;right:0;}

        /* HERO */
        .page-hero{background:linear-gradient(135deg,var(--bd),var(--bm));padding:48px 0 36px;text-align:center;margin-bottom:36px;}
        .page-hero h1{color:#fff;font-size:32px;font-weight:800;margin-bottom:8px;}
        .page-hero p{color:rgba(255,255,255,.75);font-size:15px;}
        .breadcrumb{display:flex;align-items:center;justify-content:center;gap:8px;margin-top:16px;font-size:13px;}
        .breadcrumb a{color:rgba(255,255,255,.7);text-decoration:none;}
        .breadcrumb a:hover{color:var(--acc);}
        .breadcrumb span{color:rgba(255,255,255,.5);}

        /* LAYOUT */
        .help-wrap{max-width:1100px;margin:0 auto 60px;padding:0 24px;}

        /* QUICK LINKS */
        .section-title{font-size:20px;font-weight:800;margin-bottom:20px;padding-bottom:10px;border-bottom:3px solid var(--sky);display:flex;align-items:center;gap:8px;}
        .section-title span{color:var(--bm);}

        .quick-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:40px;}
        .quick-card{background:#fff;border-radius:14px;padding:24px 16px;text-align:center;box-shadow:var(--sh);cursor:pointer;transition:all .2s;text-decoration:none;color:var(--text);border:2px solid transparent;}
        .quick-card:hover{border-color:var(--bm);transform:translateY(-3px);box-shadow:0 8px 30px rgba(21,101,192,.15);}
        .quick-card .icon{font-size:36px;margin-bottom:12px;display:block;}
        .quick-card .title{font-size:13.5px;font-weight:700;line-height:1.4;color:var(--bm);}

        /* FAQ */
        .faq-list{margin-bottom:40px;}
        .faq-item{background:#fff;border-radius:12px;margin-bottom:12px;box-shadow:var(--sh);overflow:hidden;}
        .faq-q{padding:18px 20px;font-size:15px;font-weight:700;cursor:pointer;display:flex;justify-content:space-between;align-items:center;transition:background .2s;}
        .faq-q:hover{background:var(--sky);}
        .faq-q .arrow{font-size:18px;transition:transform .25s;color:var(--bm);}
        .faq-a{display:none;padding:0 20px 18px;font-size:14px;line-height:1.75;color:#455a64;border-top:1px solid var(--gl);}
        .faq-a.open{display:block;}
        .faq-q.active{background:var(--sky);color:var(--bm);}
        .faq-q.active .arrow{transform:rotate(180deg);}

        /* QUY ĐỊNH */
        .rules-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:40px;}
        .rule-box{background:#fff;border-radius:14px;padding:24px;box-shadow:var(--sh);}
        .rule-box h4{font-size:15px;font-weight:800;margin-bottom:14px;display:flex;align-items:center;gap:8px;color:var(--bd);}
        .rule-box ul{list-style:none;padding:0;}
        .rule-box ul li{font-size:13.5px;padding:7px 0;border-bottom:1px solid var(--gl);display:flex;align-items:flex-start;gap:8px;line-height:1.5;}
        .rule-box ul li:last-child{border-bottom:none;}
        .rule-box ul li::before{content:'✅';flex-shrink:0;font-size:12px;margin-top:2px;}
        .rule-box ul li.warn::before{content:'⚠️';}
        .rule-box ul li.no::before{content:'❌';}

        /* ---- HƯỚNG DẪN MƯỢN (STEPS) ---- */
        .steps{
            display:flex;
            gap:12px;          /* tăng khoảng cách giữa các bước */
            margin-bottom:40px;
            background:#fff;
            border-radius:14px;
            padding:32px 28px;  /* padding rộng hơn */
            box-shadow:var(--sh);
            overflow-x:auto;
            align-items:flex-start;
        }
        .step{
            flex:1;
            text-align:center;
            position:relative;
            min-width:130px;    /* đủ rộng để chữ không bị ép */
            padding:0 8px;
        }
        .step:not(:last-child)::after{
            content:'→';
            position:absolute;
            right:-16px;
            top:20px;
            font-size:20px;
            color:var(--bl);
            font-weight:900;
        }
        .step-num{width:48px;height:48px;border-radius:50%;background:var(--bm);color:#fff;font-size:18px;font-weight:800;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;}
        .step-icon{font-size:26px;margin-bottom:10px;}
        .step-text{font-size:13px;font-weight:600;line-height:1.5;color:var(--text);}

        /* LIÊN HỆ HỖ TRỢ */
        .support-box{background:linear-gradient(135deg,var(--bd),var(--bm));border-radius:16px;padding:32px;text-align:center;color:#fff;margin-bottom:40px;}
        .support-box h3{font-size:22px;font-weight:800;margin-bottom:8px;}
        .support-box p{font-size:14px;opacity:.85;margin-bottom:20px;}
        .support-btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;}
        .sbtn{display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:10px;font-size:14px;font-weight:700;text-decoration:none;transition:all .2s;font-family:inherit;border:none;cursor:pointer;}
        .sbtn-white{background:#fff;color:var(--bd);}
        .sbtn-white:hover{background:#e3f2fd;}
        .sbtn-outline{background:rgba(255,255,255,.15);color:#fff;border:2px solid rgba(255,255,255,.4);}
        .sbtn-outline:hover{background:rgba(255,255,255,.25);}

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
            .quick-grid{grid-template-columns:repeat(2,1fr);}
            .rules-grid{grid-template-columns:1fr;}
            .steps{flex-direction:column;gap:24px;align-items:center;}
            .step:not(:last-child)::after{content:'↓';right:auto;top:auto;bottom:-20px;left:50%;transform:translateX(-50%);}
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
        <a href="{{ route('user.help') }}" class="act">❓ Trợ giúp</a>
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

{{-- HERO --}}
<div class="page-hero">
    <h1>❓ Trợ giúp</h1>
    <p>Hướng dẫn sử dụng thư viện và giải đáp thắc mắc</p>
    <div class="breadcrumb">
        <a href="{{ route('user.home') }}">Trang chủ</a>
        <span>›</span>
        <span style="color:#fff;">Trợ giúp</span>
    </div>
</div>

<div class="help-wrap">

    {{-- QUICK LINKS --}}
    <div class="section-title">🔗 Truy cập <span>nhanh</span></div>
    <div class="quick-grid">
        <a href="#huong-dan-muon" class="quick-card">
            <span class="icon">📖</span>
            <div class="title">Hướng dẫn mượn trả sách</div>
        </a>
        <a href="#noi-quy" class="quick-card">
            <span class="icon">📋</span>
            <div class="title">Nội quy thư viện</div>
        </a>
        <a href="#faq" class="quick-card">
            <span class="icon">❓</span>
            <div class="title">Câu hỏi thường gặp</div>
        </a>
        <a href="#gia-han" class="quick-card">
            <span class="icon">🔄</span>
            <div class="title">Hướng dẫn gia hạn tài liệu</div>
        </a>
        <a href="{{ route('user.search') }}" class="quick-card">
            <span class="icon">🔍</span>
            <div class="title">Hướng dẫn tìm kiếm sách</div>
        </a>
        <a href="{{ route('user.profile') }}" class="quick-card">
            <span class="icon">👤</span>
            <div class="title">Quản lý tài khoản bạn đọc</div>
        </a>
        <a href="{{ route('user.history') }}" class="quick-card">
            <span class="icon">📅</span>
            <div class="title">Xem lịch sử mượn sách</div>
        </a>
        <a href="{{ route('user.contact') }}" class="quick-card">
            <span class="icon">📞</span>
            <div class="title">Liên hệ hỗ trợ trực tiếp</div>
        </a>
    </div>

    {{-- HƯỚNG DẪN MƯỢN --}}
    <div id="huong-dan-muon" class="section-title" style="margin-top:8px;">📖 Quy trình <span>mượn sách</span></div>
    <div class="steps">
        <div class="step">
            <div class="step-num">1</div>
            <div class="step-icon">🔍</div>
            <div class="step-text">Tra cứu sách trên hệ thống online</div>
        </div>
        <div class="step">
            <div class="step-num">2</div>
            <div class="step-icon">🛒</div>
            <div class="step-text">Đặt mượn sách qua website</div>
        </div>
        <div class="step">
            <div class="step-num">3</div>
            <div class="step-icon">🏫</div>
            <div class="step-text">Đến thư viện xuất trình thẻ SV</div>
        </div>
        <div class="step">
            <div class="step-num">4</div>
            <div class="step-icon">📚</div>
            <div class="step-text">Nhận sách tại quầy thủ thư</div>
        </div>
        <div class="step">
            <div class="step-num">5</div>
            <div class="step-icon">📅</div>
            <div class="step-text">Mượn tối đa 14 ngày</div>
        </div>
        <div class="step">
            <div class="step-num">6</div>
            <div class="step-icon">↩️</div>
            <div class="step-text">Trả sách đúng hạn tại quầy</div>
        </div>
    </div>

    {{-- NỘI QUY --}}
    <div id="noi-quy" class="section-title">📋 Nội quy <span>thư viện</span></div>
    <div class="rules-grid">
        <div class="rule-box">
            <h4>✅ Quy định mượn sách</h4>
            <ul>
                <li>Mỗi độc giả mượn tối đa <strong>3 cuốn/lần</strong></li>
                <li>Thời hạn mượn tối đa <strong>14 ngày</strong></li>
                <li>Được gia hạn <strong>1 lần</strong>, thêm tối đa 7 ngày</li>
                <li>Gia hạn phải thực hiện <strong>trước ngày hết hạn</strong></li>
                <li>Xuất trình thẻ sinh viên khi đến nhận sách</li>
            </ul>
        </div>
        <div class="rule-box">
            <h4>⚠️ Phạt & bồi thường</h4>
            <ul>
                <li class="warn">Trả trễ hạn: phạt <strong>5.000đ/cuốn/ngày</strong></li>
                <li class="warn">Phải thanh toán phạt trước khi mượn tiếp</li>
                <li class="no">Làm hỏng nhẹ: phạt <strong>20.000đ/cuốn</strong></li>
                <li class="no">Làm hỏng nặng: bồi thường <strong>50% giá sách</strong></li>
                <li class="no">Làm mất sách: bồi thường <strong>100% giá sách</strong></li>
            </ul>
        </div>
        <div class="rule-box">
            <h4>🏛️ Nội quy phòng đọc</h4>
            <ul>
                <li>Giữ trật tự, không gây ồn ào</li>
                <li>Không mang túi xách vào phòng đọc</li>
                <li>Không ăn uống trong thư viện</li>
                <li>Điện thoại để chế độ rung hoặc tắt tiếng</li>
                <li>Không đánh dấu, viết vào sách của thư viện</li>
            </ul>
        </div>

        {{-- GIỜ MỞ CỬA -- bỏ 2 dòng bị lặp --}}
        <div class="rule-box">
            <h4>🕐 Giờ mở cửa</h4>
            <ul>
                @php
                    $now      = \Carbon\Carbon::now('Asia/Ho_Chi_Minh');
                    $mins     = $now->hour * 60 + $now->minute;
                    $thu      = $now->dayOfWeek; // 1=T2…6=T7, 0=CN
                    $moCua    = ($thu >= 1 && $thu <= 6)
                                 && ($mins >= 450 && $mins < 1080);
                @endphp
                <li>
                    Thứ 2 – Thứ 7: <strong>07:30 – 18:00</strong>
                    @if($moCua)
                        <span style="background:green;color:white;padding:2px 8px;border-radius:4px;font-size:12px;">Mở cửa</span>
                    @else
                        <span style="background:red;color:white;padding:2px 8px;border-radius:4px;font-size:12px;">Đóng cửa</span>
                    @endif
                </li>
                <li class="no">Chủ nhật: <strong>Nghỉ</strong></li>
                <li class="no">Ngày lễ, Tết: <strong>Nghỉ</strong></li>
            </ul>
        </div>
    </div>

    {{-- GIA HẠN --}}
    <div id="gia-han" class="section-title">🔄 Hướng dẫn <span>gia hạn online</span></div>
    <div style="background:#fff;border-radius:14px;padding:24px;box-shadow:var(--sh);margin-bottom:40px;">
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">
            <div style="text-align:center;padding:16px;">
                <div style="font-size:32px;margin-bottom:10px;">👤</div>
                <div style="font-weight:700;margin-bottom:6px;">Bước 1</div>
                <div style="font-size:13.5px;color:var(--gt);">Đăng nhập vào tài khoản của bạn</div>
            </div>
            <div style="text-align:center;padding:16px;">
                <div style="font-size:32px;margin-bottom:10px;">📅</div>
                <div style="font-weight:700;margin-bottom:6px;">Bước 2</div>
                <div style="font-size:13.5px;color:var(--gt);">Vào mục <strong>Lịch sử mượn sách</strong>, tìm sách cần gia hạn</div>
            </div>
            <div style="text-align:center;padding:16px;">
                <div style="font-size:32px;margin-bottom:10px;">✅</div>
                <div style="font-weight:700;margin-bottom:6px;">Bước 3</div>
                <div style="font-size:13.5px;color:var(--gt);">Bấm nút <strong>Gia hạn</strong> – hệ thống tự động cộng thêm 7 ngày</div>
            </div>
        </div>
        <div style="background:var(--sky);border-radius:10px;padding:14px 18px;margin-top:12px;font-size:13.5px;color:#1565C0;">
            ⚠️ <strong>Lưu ý:</strong> Chỉ được gia hạn <strong>1 lần/cuốn</strong> và phải thực hiện <strong>trước ngày hết hạn</strong>. Sách đã quá hạn không thể gia hạn online, vui lòng liên hệ trực tiếp thủ thư.
        </div>
    </div>

    {{-- FAQ --}}
    <div id="faq" class="section-title">💬 Câu hỏi <span>thường gặp</span></div>
    <div class="faq-list">
        <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
                <span>🎓 Sinh viên cần làm gì để được mượn sách?</span>
                <span class="arrow">▼</span>
            </div>
            <div class="faq-a">
                Sinh viên cần đăng ký tài khoản trên hệ thống bằng email trường, sau đó đến thư viện xuất trình thẻ sinh viên để được kích hoạt tài khoản. Sau khi kích hoạt, bạn có thể tra cứu và đặt mượn sách online.
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
                <span>📚 Mỗi lần được mượn tối đa bao nhiêu cuốn?</span>
                <span class="arrow">▼</span>
            </div>
            <div class="faq-a">
                Mỗi độc giả được mượn tối đa <strong>3 cuốn sách</strong> cùng lúc. Thời hạn mượn là <strong>14 ngày</strong> kể từ ngày nhận sách.
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
                <span>🔄 Tôi có thể gia hạn mượn sách không?</span>
                <span class="arrow">▼</span>
            </div>
            <div class="faq-a">
                Có, bạn được gia hạn <strong>1 lần/cuốn</strong>, thêm tối đa 7 ngày. Gia hạn phải được thực hiện trước ngày hết hạn tại mục <strong>Lịch sử mượn sách</strong> trên hệ thống hoặc liên hệ trực tiếp thủ thư.
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
                <span>💰 Trả sách trễ có bị phạt không?</span>
                <span class="arrow">▼</span>
            </div>
            <div class="faq-a">
                Có. Mức phạt là <strong>5.000đ/cuốn/ngày</strong> trễ hạn. Tiền phạt tự động tích lũy và phải được thanh toán trước khi mượn sách tiếp theo. Vui lòng trả sách đúng hạn để tránh phát sinh phí phạt.
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
                <span>📖 Làm mất hoặc làm hỏng sách thì phải làm gì?</span>
                <span class="arrow">▼</span>
            </div>
            <div class="faq-a">
                Bạn cần liên hệ trực tiếp với thủ thư để được tư vấn. Trường hợp làm mất, bạn cần bồi thường <strong>100% giá bìa</strong> của cuốn sách đó. Trường hợp làm hỏng nặng, bồi thường <strong>50% giá bìa</strong>.
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
                <span>🔑 Tôi quên mật khẩu thì phải làm gì?</span>
                <span class="arrow">▼</span>
            </div>
            <div class="faq-a">
                Vào trang <strong>Đăng nhập</strong> → bấm <strong>"Quên mật khẩu?"</strong> → nhập email đã đăng ký → hệ thống sẽ gửi link đặt lại mật khẩu về email của bạn.
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
                <span>📧 Làm sao để thay đổi thông tin cá nhân?</span>
                <span class="arrow">▼</span>
            </div>
            <div class="faq-a">
                Đăng nhập vào tài khoản → vào mục <strong>Hồ sơ cá nhân</strong> → bấm <strong>"Chỉnh sửa thông tin"</strong> → cập nhật thông tin → bấm <strong>"Lưu thay đổi"</strong>.
            </div>
        </div>
        <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
                <span>🏛️ Sinh viên ngoài trường có được sử dụng thư viện không?</span>
                <span class="arrow">▼</span>
            </div>
            <div class="faq-a">
                Thư viện phục vụ chủ yếu cho sinh viên, giảng viên và cán bộ nhà trường. Đối tượng ngoài trường vui lòng liên hệ trực tiếp Ban Giám đốc thư viện để được tư vấn cụ thể.
            </div>
        </div>
    </div>

    {{-- LIÊN HỆ HỖ TRỢ --}}
    <div class="support-box">
        <h3>🤝 Cần hỗ trợ thêm?</h3>
        <p>Đội ngũ thủ thư luôn sẵn sàng giải đáp mọi thắc mắc của bạn</p>
        <div class="support-btns">
            <a href="{{ route('user.contact') }}" class="sbtn sbtn-white">
                💬 Liên hệ chúng tôi
            </a>
            <a href="tel:02438692243" class="sbtn sbtn-outline">
                📞 (84-24) 3869 2243
            </a>
            <a href="mailto:thuvien@taquangbuu.edu.vn" class="sbtn sbtn-outline">
                ✉️ thuvien@taquangbuu.edu.vn
            </a>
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
    function toggleFaq(el) {
        const answer = el.nextElementSibling;
        const isOpen = answer.classList.contains('open');
        document.querySelectorAll('.faq-a').forEach(a => a.classList.remove('open'));
        document.querySelectorAll('.faq-q').forEach(q => q.classList.remove('active'));
        if (!isOpen) {
            answer.classList.add('open');
            el.classList.add('active');
        }
    }

    document.querySelectorAll('.lbtn').forEach(b => {
        b.addEventListener('click', () => {
            document.querySelectorAll('.lbtn').forEach(x => x.classList.remove('act'));
            b.classList.add('act');
        });
    });

    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            e.preventDefault();
            const target = document.querySelector(a.getAttribute('href'));
            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });
</script>
</body>
</html>
