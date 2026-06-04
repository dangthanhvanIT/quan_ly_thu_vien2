<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dịch vụ – Thư Viện Tạ Quang Bửu</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--bd:#0d47a1;--bm:#1976D2;--bl:#42a5f5;--sky:#e3f2fd;--acc:#FFC107;--dark:#0d1b2a;--navy:#102a43;--gl:#f0f4f8;--gm:#dde3ea;--gt:#607d8b;--text:#1a2b3c;--sh:0 4px 24px rgba(21,101,192,.10);}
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
        .page-hero{background:linear-gradient(135deg,var(--bd),var(--bm));padding:48px 0 36px;text-align:center;margin-bottom:36px;}
        .page-hero h1{color:#fff;font-size:32px;font-weight:800;margin-bottom:8px;}
        .page-hero p{color:rgba(255,255,255,.75);font-size:15px;}
        .breadcrumb{display:flex;align-items:center;justify-content:center;gap:8px;margin-top:16px;font-size:13px;}
        .breadcrumb a{color:rgba(255,255,255,.7);text-decoration:none;}
        .breadcrumb span{color:rgba(255,255,255,.5);}
        .wrap{max-width:1100px;margin:0 auto 60px;padding:0 24px;}
        .section-title{font-size:20px;font-weight:800;margin-bottom:20px;padding-bottom:10px;border-bottom:3px solid var(--sky);display:flex;align-items:center;gap:8px;}
        .section-title span{color:var(--bm);}
        .sv-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:40px;}
        .sv-card{background:#fff;border-radius:16px;padding:28px 24px;box-shadow:var(--sh);transition:all .2s;border:2px solid transparent;}
        .sv-card:hover{border-color:var(--bm);transform:translateY(-4px);box-shadow:0 10px 36px rgba(21,101,192,.15);}
        .sv-icon{font-size:42px;margin-bottom:14px;}
        .sv-card h3{font-size:16px;font-weight:800;margin-bottom:10px;color:var(--bd);}
        .sv-card p{font-size:13.5px;color:var(--gt);line-height:1.7;margin-bottom:14px;}
        .sv-card ul{list-style:none;padding:0;}
        .sv-card ul li{font-size:13px;padding:5px 0;border-bottom:1px solid var(--gl);display:flex;align-items:center;gap:8px;color:var(--text);}
        .sv-card ul li:last-child{border-bottom:none;}
        .sv-card ul li::before{content:'✓';color:var(--bm);font-weight:800;font-size:12px;}
        .sv-badge{display:inline-block;background:var(--sky);color:var(--bm);font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;margin-bottom:12px;}
        .sv-badge.free{background:#e8f5e9;color:#2e7d32;}
        .sv-badge.paid{background:#fff3e0;color:#e65100;}
        .cta-box{background:linear-gradient(135deg,var(--bd),var(--bm));border-radius:16px;padding:36px;text-align:center;color:#fff;margin-bottom:40px;}
        .cta-box h3{font-size:22px;font-weight:800;margin-bottom:8px;}
        .cta-box p{font-size:14px;opacity:.85;margin-bottom:20px;}
        .cta-btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;}
        .cbtn{display:inline-flex;align-items:center;gap:8px;padding:12px 24px;border-radius:10px;font-size:14px;font-weight:700;text-decoration:none;transition:all .2s;}
        .cbtn-white{background:#fff;color:var(--bd);}
        .cbtn-white:hover{background:#e3f2fd;}
        .cbtn-outline{background:rgba(255,255,255,.15);color:#fff;border:2px solid rgba(255,255,255,.4);}
        .cbtn-outline:hover{background:rgba(255,255,255,.25);}
        .info-strip{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:40px;}
        .info-card{background:#fff;border-radius:12px;padding:20px;text-align:center;box-shadow:var(--sh);}
        .info-card .num{font-size:28px;font-weight:800;color:var(--bm);margin-bottom:4px;}
        .info-card .lbl{font-size:13px;color:var(--gt);}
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
        @media(max-width:768px){.sv-grid{grid-template-columns:1fr;}.info-strip{grid-template-columns:repeat(2,1fr);}.fin{grid-template-columns:1fr;}}
    </style>
</head>
<body>
<div class="topbar"><div class="w"><span>📚 Chào mừng đến Thư Viện – Tạ Quang Bửu</span><div style="display:flex;align-items:center;"><a href="{{ route('user.home') }}">Cổng thông tin</a><a href="#">Tài nguyên số</a><a href="#">Tra cứu trực tuyến</a><button class="lbtn act">🇻🇳 VI</button><button class="lbtn">🇬🇧 EN</button></div></div></div>
<header><div class="w hdr">
        <a class="logo" href="{{ route('user.home') }}"><div class="lbox">📖</div><div class="ltxt"><div class="l1">Trường Cao Đẳng</div><div class="l2">Thư Viện</div><div class="l3">Tạ Quang Bửu</div></div></a>
        <div class="hdiv"></div>
        <form method="GET" action="{{ route('user.search') }}" style="flex:1;max-width:500px;"><div class="hs" style="width:100%"><input type="text" name="keyword" placeholder="Tìm sách, tác giả, ISBN…"><button type="submit">🔍 Tìm</button></div></form>
        <div class="hact"><div class="notif">🔔<div class="badge-dot"></div></div>
            @if(Session::get('user'))<a class="ubtn" href="{{ route('user.profile') }}"><div class="av">{{ strtoupper(substr(Session::get('user')['name'],0,2)) }}</div><span class="uname">{{ Session::get('user')['name'] }}</span></a>
            @else<a class="ubtn" href="{{ route('user.login') }}"><div class="av">👤</div><span class="uname">Đăng nhập</span></a>@endif
        </div>
    </div></header>
<nav><div class="w nav">
        <a href="{{ route('user.home') }}">🏠 Trang chủ</a>
        <a href="{{ route('user.search') }}">🔍 Tìm kiếm</a>
        <a href="{{ route('user.services') }}" class="act">📦 Dịch vụ</a>
        <a href="{{ route('user.news') }}">📰 Tin tức</a>
        <a href="{{ route('user.history') }}">📅 Lịch sử</a>
        <a href="{{ route('user.help') }}">❓ Trợ giúp</a>
        <a href="{{ route('user.contact') }}">📞 Liên hệ</a>
        @if(Session::get('user'))<form method="POST" action="{{ route('user.logout') }}" style="display:inline;margin-left:auto">@csrf<button type="submit" style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.3);color:#fff;padding:13px 16px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;text-transform:uppercase;letter-spacing:.4px;">🚪 Đăng xuất</button></form>
        @else<a href="{{ route('user.login') }}" style="margin-left:auto;background:var(--acc);color:var(--dark)!important;">🔑 Đăng nhập</a>@endif
    </div></nav>

<div class="page-hero">
    <h1>📦 Dịch vụ thư viện</h1>
    <p>Đa dạng dịch vụ hỗ trợ học tập và nghiên cứu</p>
    <div class="breadcrumb"><a href="{{ route('user.home') }}">Trang chủ</a><span>›</span><span style="color:#fff;">Dịch vụ</span></div>
</div>

<div class="wrap">
    <div class="info-strip">
        <div class="info-card"><div class="num">10.000+</div><div class="lbl">Đầu sách</div></div>
        <div class="info-card"><div class="num">500+</div><div class="lbl">Sinh viên/ngày</div></div>
        <div class="info-card"><div class="num">3</div><div class="lbl">Cuốn/lần mượn</div></div>
        <div class="info-card"><div class="num">14</div><div class="lbl">Ngày mượn tối đa</div></div>
    </div>

    <div class="section-title">📋 Các dịch vụ <span>chính</span></div>
    <div class="sv-grid">
        <div class="sv-card">
            <div class="sv-icon">📚</div>
            <span class="sv-badge free">Miễn phí</span>
            <h3>Mượn & Trả sách</h3>
            <p>Dịch vụ mượn sách giáo trình, tài liệu tham khảo phục vụ học tập và nghiên cứu.</p>
            <ul>
                <li>Tối đa 3 cuốn/lần mượn</li>
                <li>Thời hạn 14 ngày</li>
                <li>Gia hạn 1 lần thêm 7 ngày</li>
                <li>Đặt mượn trước online</li>
            </ul>
        </div>
        <div class="sv-card">
            <div class="sv-icon">🖥️</div>
            <span class="sv-badge free">Miễn phí</span>
            <h3>Phòng đọc & Tra cứu</h3>
            <p>Không gian đọc sách yên tĩnh, thoải mái với hệ thống máy tính tra cứu tài liệu.</p>
            <ul>
                <li>Phòng đọc yên tĩnh</li>
                <li>Máy tính tra cứu miễn phí</li>
                <li>Wifi tốc độ cao</li>
                <li>Điều hoà mát mẻ</li>
            </ul>
        </div>
        <div class="sv-card">
            <div class="sv-icon">🔍</div>
            <span class="sv-badge free">Miễn phí</span>
            <h3>Tra cứu tài liệu Online</h3>
            <p>Hệ thống tra cứu trực tuyến giúp tìm kiếm sách nhanh chóng mọi lúc mọi nơi.</p>
            <ul>
                <li>Tìm theo tên sách, tác giả</li>
                <li>Tìm theo ISBN, thể loại</li>
                <li>Kiểm tra sách còn hay hết</li>
                <li>Đặt mượn trực tuyến</li>
            </ul>
        </div>
        <div class="sv-card">
            <div class="sv-icon">📰</div>
            <span class="sv-badge free">Miễn phí</span>
            <h3>Tài nguyên số</h3>
            <p>Kho tài liệu số phong phú bao gồm sách điện tử, tạp chí khoa học và luận văn.</p>
            <ul>
                <li>Sách điện tử (eBook)</li>
                <li>Tạp chí khoa học</li>
                <li>Luận văn, luận án</li>
                <li>Tài liệu tham khảo số</li>
            </ul>
        </div>
        <div class="sv-card">
            <div class="sv-icon">🖨️</div>
            <span class="sv-badge paid">Có phí</span>
            <h3>In ấn & Photocopy</h3>
            <p>Dịch vụ in ấn và photocopy tài liệu phục vụ nhu cầu học tập của sinh viên.</p>
            <ul>
                <li>In đen trắng: 500đ/trang</li>
                <li>In màu: 2.000đ/trang</li>
                <li>Photocopy: 500đ/trang</li>
                <li>Scan tài liệu</li>
            </ul>
        </div>
        <div class="sv-card">
            <div class="sv-icon">🎓</div>
            <span class="sv-badge free">Miễn phí</span>
            <h3>Hỗ trợ học tập</h3>
            <p>Đội ngũ thủ thư nhiệt tình hỗ trợ tư vấn tài liệu và hướng dẫn sử dụng thư viện.</p>
            <ul>
                <li>Tư vấn tìm tài liệu</li>
                <li>Hướng dẫn tra cứu</li>
                <li>Giới thiệu sách mới</li>
                <li>Hỗ trợ đề tài nghiên cứu</li>
            </ul>
        </div>
    </div>

    <div class="cta-box">
        <h3>🚀 Bắt đầu sử dụng dịch vụ ngay!</h3>
        <p>Đăng ký tài khoản miễn phí để trải nghiệm đầy đủ các dịch vụ của thư viện</p>
        <div class="cta-btns">
            @if(Session::get('user'))
                <a href="{{ route('user.search') }}" class="cbtn cbtn-white">🔍 Tìm kiếm sách ngay</a>
                <a href="{{ route('user.history') }}" class="cbtn cbtn-outline">📅 Xem lịch sử mượn</a>
            @else
                <a href="{{ route('user.login') }}" class="cbtn cbtn-white">🔑 Đăng ký / Đăng nhập</a>
                <a href="{{ route('user.help') }}" class="cbtn cbtn-outline">❓ Xem hướng dẫn</a>
            @endif
        </div>
    </div>
</div>

<div style="height:1px;background:#dde3ea;"></div>
<footer>
    <div class="ftop"><div class="fin">
            <div class="fb"><div class="logo" style="margin-bottom:4px;"><div class="lbox" style="background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.15);">📖</div><div class="ltxt"><div class="l1">Trường Cao Đẳng</div><div class="l2">Thư Viện</div><div class="l3">Tạ Quang Bửu</div></div></div><p>Cung cấp dịch vụ thư viện hiện đại, hỗ trợ sinh viên tra cứu, mượn trả tài liệu.</p><div class="socs"><a class="soc" href="#">f</a><a class="soc" href="#">▶</a><a class="soc" href="#">✉</a><a class="soc" href="#">Z</a></div></div>
            <div class="fc"><h4>Dịch vụ</h4><ul><li><a href="#">Mượn / trả sách</a></li><li><a href="#">Tài nguyên số</a></li><li><a href="#">Tra cứu tài liệu</a></li></ul></div>
            <div class="fc"><h4>Tài khoản</h4><ul><li><a href="{{ route('user.login') }}">Đăng nhập</a></li><li><a href="{{ route('user.register') }}">Đăng ký</a></li><li><a href="{{ route('user.history') }}">Lịch sử mượn</a></li><li><a href="{{ route('user.profile') }}">Hồ sơ cá nhân</a></li></ul></div>
            <div class="fc fct"><h4>Liên hệ</h4><p><span class="ic">📍</span>Tòa A17, Số 17 Tạ Quang Bửu, Hà Nội</p><p><span class="ic">📞</span>(84-24) 3869 2243</p><p><span class="ic">✉️</span>thuvien@taquangbuu.edu.vn</p><p><span class="ic">🕐</span>T2–T6: 7:30–17:00 | T7: 7:30–11:30</p></div>
        </div></div>
    <div class="fbot"><div class="fbot-in"><div class="fcp">© 2026 Thư Viện – Tạ Quang Bửu.</div><div class="fls"><a href="#">Chính sách bảo mật</a><a href="#">Điều khoản sử dụng</a></div></div></div>
</footer>
<script>document.querySelectorAll('.lbtn').forEach(b=>{b.addEventListener('click',()=>{document.querySelectorAll('.lbtn').forEach(x=>x.classList.remove('act'));b.classList.add('act');});});</script>
</body>
</html>
