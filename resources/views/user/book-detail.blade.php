<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->Title }} – Thư Viện Tạ Quang Bửu</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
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
        .hs button{background:var(--acc);border:none;padding:0 18px;color:var(--dark);font-weight:700;font-size:13px;cursor:pointer;font-family:inherit;transition:background .2s;}
        .hs button:hover{background:var(--acl);}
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
        /* PAGE HERO */
        .page-hero{background:linear-gradient(135deg,var(--bd) 0%,var(--bm) 100%);padding:32px 24px;position:relative;overflow:hidden;}
        .page-hero::after{content:'';position:absolute;bottom:-1px;left:0;right:0;height:40px;background:var(--gl);clip-path:ellipse(55% 100% at 50% 100%);}
        .page-hero .w{display:flex;align-items:center;gap:12px;position:relative;}
        .page-hero a{color:rgba(255,255,255,.7);text-decoration:none;font-size:13px;}
        .page-hero a:hover{color:#fff;}
        .page-hero span{color:rgba(255,255,255,.4);margin:0 6px;}
        .page-hero .current{color:#fff;font-weight:600;font-size:13px;}
        /* MAIN */
        .main{max-width:1000px;margin:0 auto;padding:40px 24px 60px;}
        /* CARD CHI TIẾT */
        .detail-card{background:#fff;border-radius:20px;box-shadow:var(--shl);overflow:hidden;display:grid;grid-template-columns:280px 1fr;gap:0;}
        .detail-cover{background:linear-gradient(135deg,#e3f2fd,#90caf9);display:flex;align-items:center;justify-content:center;font-size:80px;min-height:380px;position:relative;}
        .detail-cover img{width:100%;height:100%;object-fit:cover;position:absolute;inset:0;}
        .detail-cover .status-badge{position:absolute;top:16px;right:16px;padding:6px 14px;border-radius:20px;font-size:12px;font-weight:700;}
        .detail-cover .status-badge.av{background:#dcfce7;color:#15803d;}
        .detail-cover .status-badge.bw{background:#fee2e2;color:#b91c1c;}
        .detail-cover .status-badge.lt{background:#fef9c3;color:#92400e;}
        .detail-info{padding:36px 40px;}
        .detail-cat{display:inline-block;background:#e3f2fd;color:var(--bm);padding:4px 14px;border-radius:20px;font-size:12px;font-weight:700;margin-bottom:14px;}
        .detail-title{font-size:26px;font-weight:800;line-height:1.3;margin-bottom:8px;color:var(--dark);}
        .detail-author{color:var(--gt);font-size:15px;margin-bottom:24px;display:flex;align-items:center;gap:6px;}
        .info-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:28px;}
        .info-item{background:var(--gl);border-radius:10px;padding:14px 16px;}
        .info-item .label{font-size:11px;color:var(--gt);font-weight:600;text-transform:uppercase;letter-spacing:.8px;margin-bottom:4px;}
        .info-item .value{font-size:14px;font-weight:700;color:var(--dark);}
        .copies-row{display:flex;align-items:center;gap:12px;padding:16px 20px;background:linear-gradient(135deg,#e8f5e9,#f1f8e9);border-radius:12px;margin-bottom:28px;border:1px solid #c8e6c9;}
        .copies-row .num{font-size:28px;font-weight:800;color:#2e7d32;}
        .copies-row .txt{font-size:13px;color:#388e3c;font-weight:600;}
        .copies-row.empty{background:linear-gradient(135deg,#ffebee,#fce4ec);border-color:#ffcdd2;}
        .copies-row.empty .num{color:#c62828;}
        .copies-row.empty .txt{color:#c62828;}
        .desc-box{background:var(--gl);border-radius:12px;padding:20px;margin-bottom:28px;}
        .desc-box h4{font-size:14px;font-weight:700;margin-bottom:10px;color:var(--bd);}
        .desc-box p{font-size:13.5px;color:var(--gt);line-height:1.75;}
        .action-row{display:flex;gap:12px;align-items:center;}
        .btn-borrow{background:linear-gradient(135deg,var(--bm),var(--bd));color:#fff;border:none;padding:14px 32px;border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;font-family:inherit;transition:all .2s;box-shadow:0 4px 15px rgba(21,101,192,.3);}
        .btn-borrow:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(21,101,192,.4);}
        .btn-back{background:#fff;color:var(--bm);border:2px solid var(--bm);padding:14px 24px;border-radius:12px;font-size:14px;font-weight:700;cursor:pointer;font-family:inherit;text-decoration:none;transition:all .2s;display:inline-flex;align-items:center;gap:6px;}
        .btn-back:hover{background:var(--sky);}
        .btn-disabled{background:var(--gm);color:var(--gt);border:none;padding:14px 32px;border-radius:12px;font-size:14px;font-weight:700;cursor:not-allowed;font-family:inherit;}
        @media(max-width:768px){
            .detail-card{grid-template-columns:1fr;}
            .detail-cover{min-height:220px;font-size:60px;}
            .info-grid{grid-template-columns:1fr;}
            .detail-info{padding:24px;}
        }
        /* FOOTER */
        .ftop{background:var(--navy);padding:52px 24px 36px;border-top:4px solid var(--bl);}
        .fin{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:2fr 1fr 1fr 1.5fr;gap:44px;}
        .fb p{color:rgba(255,255,255,.5);font-size:13px;line-height:1.75;margin-top:14px;max-width:270px;}
        .socs{display:flex;gap:10px;margin-top:18px;}
        .soc{width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.65);font-size:15px;text-decoration:none;transition:all .2s;border:1px solid rgba(255,255,255,.1);}
        .soc:hover{background:var(--bm);color:#fff;}
        .fc h4{color:#fff;font-size:13.5px;font-weight:700;margin-bottom:14px;padding-bottom:8px;border-bottom:1px solid rgba(255,255,255,.1);}
        .fc ul{list-style:none;}
        .fc ul li{margin-bottom:9px;}
        .fc ul li a{color:rgba(255,255,255,.5);text-decoration:none;font-size:13px;transition:color .2s;display:flex;align-items:center;gap:7px;}
        .fc ul li a::before{content:'›';color:var(--bl);font-size:16px;line-height:1;}
        .fc ul li a:hover{color:var(--bl);}
        .fct p{color:rgba(255,255,255,.52);font-size:13px;line-height:1.8;margin-bottom:7px;display:flex;align-items:flex-start;gap:8px;}
        .fct p .ic{color:var(--acc);flex-shrink:0;}
        .fbot{background:#080f1a;padding:16px 24px;}
        .fbot-in{max-width:1200px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;}
        .fcp{color:rgba(255,255,255,.38);font-size:12.5px;}
        .fls{display:flex;gap:20px;}
        .fls a{color:rgba(255,255,255,.38);font-size:12.5px;text-decoration:none;}
        .fls a:hover{color:var(--bl);}
        @media(max-width:960px){.fin{grid-template-columns:repeat(2,1fr);}}
    </style>
</head>

{{-- MODAL MƯỢN SÁCH --}}
<div id="borrowModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:16px;padding:32px;width:100%;max-width:460px;margin:0 24px;">
        <h3 style="font-size:18px;font-weight:800;margin-bottom:20px;">📚 Đăng ký mượn sách</h3>
        <div style="font-weight:700;color:#1976D2;margin-bottom:16px;">{{ $book->Title }}</div>
        <form method="POST" action="{{ route('user.borrow.store') }}">
            @csrf
            <input type="hidden" name="copy_id" id="selectedCopyID">
            <div style="margin-bottom:16px;">
                <label style="font-size:13px;font-weight:600;display:block;margin-bottom:8px;">Chọn bản sao:</label>
                <select id="copySelect" onchange="document.getElementById('selectedCopyID').value=this.value"
                        style="width:100%;padding:10px;border:2px solid #dde3ea;border-radius:8px;font-size:14px;">
                    <option value="">-- Chọn mã bản sao --</option>
                </select>
            </div>
            <div style="margin-bottom:20px;">
                <label style="font-size:13px;font-weight:600;display:block;margin-bottom:8px;">Ngày trả dự kiến:</label>
                <input type="date" name="due_date" required
                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                       style="width:100%;padding:10px;border:2px solid #dde3ea;border-radius:8px;font-size:14px;">
            </div>
            <div style="display:flex;gap:10px;">
                <button type="button" onclick="closeBorrowModal()"
                        style="flex:1;padding:12px;background:#f0f4f8;border:none;border-radius:8px;font-weight:600;cursor:pointer;">Hủy</button>
                <button type="submit"
                        style="flex:1;padding:12px;background:#1976D2;color:#fff;border:none;border-radius:8px;font-weight:700;cursor:pointer;">Xác nhận mượn</button>
            </div>
        </form>
    </div>
</div>

@if(session('success'))
    <div style="position:fixed;top:20px;right:20px;background:#dcfce7;color:#15803d;padding:14px 20px;border-radius:10px;font-weight:600;z-index:9999;">
        ✅ {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div style="position:fixed;top:20px;right:20px;background:#fee2e2;color:#b91c1c;padding:14px 20px;border-radius:10px;font-weight:600;z-index:9999;">
        ❌ {{ session('error') }}
    </div>
@endif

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
        <a href="{{ route('user.search') }}">🔍 Tìm kiếm</a>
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

{{-- BREADCRUMB HERO --}}
<div class="page-hero">
    <div class="w">
        <a href="{{ route('user.home') }}">🏠 Trang chủ</a>
        <span>›</span>
        <span class="current">Chi tiết sách</span>
    </div>
</div>

{{-- NỘI DUNG CHI TIẾT --}}
<div class="main">
    @php
        if($availableCopies > 3) {
            $badgeClass = 'av'; $badgeText = 'Còn sách';
        } elseif($availableCopies > 0) {
            $badgeClass = 'lt'; $badgeText = 'Còn ít';
        } else {
            $badgeClass = 'bw'; $badgeText = 'Hết sách';
        }
    @endphp

    <div class="detail-card">

        {{-- CỘT TRÁI: ẢNH BÌA --}}
        <div class="detail-cover">
            @if(!empty($book->image))
                <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->Title }}">
            @else
                📖
            @endif
            <div class="status-badge {{ $badgeClass }}">{{ $badgeText }}</div>
        </div>

        {{-- CỘT PHẢI: THÔNG TIN --}}
        <div class="detail-info">

            <div class="detail-cat">{{ $book->CatName ?? 'Chưa phân loại' }}</div>
            <div class="detail-title">{{ $book->Title }}</div>
            <div class="detail-author">👤 {{ $book->Author ?? 'Chưa cập nhật' }}</div>

            {{-- SỐ BẢN CÒN --}}
            <div class="copies-row {{ $availableCopies == 0 ? 'empty' : '' }}">
                <div class="num">{{ $availableCopies }}</div>
                <div>
                    <div class="txt">{{ $availableCopies > 0 ? 'bản sách đang có sẵn' : 'Hiện đang hết sách' }}</div>
                    <div style="font-size:12px;color:var(--gt);margin-top:2px;">Cập nhật theo thời gian thực</div>
                </div>
            </div>

            {{-- THÔNG TIN CHI TIẾT --}}
            <div class="info-grid">
                <div class="info-item">
                    <div class="label">Năm xuất bản</div>
                    <div class="value">{{ $book->publishYear ?? '—' }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Vị trí kệ</div>
                    <div class="value">📍 {{ $book->ShelfLocation ?? '—' }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Tổng số bản</div>
                    <div class="value">{{ $book->QuantityTotal ?? '—' }}</div>
                </div>
            </div>

            {{-- MÔ TẢ --}}
            @if(!empty($book->Description))
                <div class="desc-box">
                    <h4>📝 Mô tả sách</h4>
                    <p>{{ $book->Description }}</p>
                </div>
            @endif

            {{-- NÚT HÀNH ĐỘNG --}}
            <div class="action-row">
                @if($availableCopies > 0)
                    <button class="btn-borrow"
                            onclick="openBorrowModal({{ $book->Book_ID }}, '{{ addslashes($book->Title) }}')">
                        📚 Mượn sách
                    </button>
                @else
                    <button class="btn-disabled" disabled>❌ Hết sách</button>
                @endif
                <a href="{{ route('user.home') }}" class="btn-back">← Quay lại</a>
            </div>

        </div>
    </div>
</div>

{{-- FOOTER --}}
<div style="height:1px;background:var(--gm)"></div>
<footer>
    <div class="ftop">
        <div class="fin">
            <div class="fb">
                <div class="logo" style="margin-bottom:4px;">
                    <div class="lbox" style="background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.15);">📖</div>
                    <div class="ltxt"><div class="l1">Trường Cao Đẳng</div><div class="l2">Thư Viện</div><div class="l3">Tạ Quang Bửu</div></div>
                </div>
                <p>Cung cấp dịch vụ thư viện hiện đại, hỗ trợ sinh viên tra cứu, mượn trả tài liệu và tiếp cận kho học liệu số phong phú.</p>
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
                    <li><a href="#">Không gian học tập</a></li>
                    <li><a href="#">In ấn &amp; Photocopy</a></li>
                </ul>
            </div>
            <div class="fc">
                <h4>Tài khoản</h4>
                <ul>
                    <li><a href="{{ route('user.login') }}">Đăng nhập</a></li>
                    <li><a href="{{ route('user.register') }}">Đăng ký</a></li>
                    <li><a href="{{ route('user.history') }}">Lịch sử mượn</a></li>
                    <li><a href="{{ route('user.profile') }}">Hồ sơ cá nhân</a></li>
                    <li><a href="{{ route('user.help') }}">Trợ giúp</a></li>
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
            <div class="fcp">© 2026 Thư Viện – Tạ Quang Bửu. Bản quyền thuộc về nhà trường.</div>
            <div class="fls">
                <a href="#">Chính sách bảo mật</a>
                <a href="#">Điều khoản sử dụng</a>
                <a href="#">Liên hệ</a>
            </div>
        </div>
    </div>
</footer>

<script>
    // 1. Kiểm tra session đúng cách
    var isLoggedIn = {{ Session::has('user') ? 'true' : 'false' }};
    var loginUrl = "{{ route('user.login') }}";

    function openBorrowModal(bookId, bookTitle) {
        // 2. Nếu chưa đăng nhập thì chuyển hướng
        if (!isLoggedIn) {
            window.location.href = loginUrl;
            return;
        }

        // 3. Hiển thị modal
        document.getElementById('borrowModal').style.display = 'flex';

        // 4. Gọi API lấy bản sao (Đảm bảo route này tồn tại)
        fetch('/api/book-copies/' + bookId)
            .then(r => r.json())
            .then(copies => {
                const sel = document.getElementById('copySelect');
                sel.innerHTML = '<option value="">-- Chọn mã bản sao --</option>';

                // SỬA LỖI Ở ĐÂY: Dùng backtick (`) thay vì nháy đơn để template literal hoạt động
                copies.forEach(c => {
                    sel.innerHTML += `<option value="${c.CopyID}">${c.CopyCode}</option>`;
                });
            })
            .catch(err => {
                console.error("Lỗi khi tải dữ liệu:", err);
            });
    }

    function closeBorrowModal() {
        document.getElementById('borrowModal').style.display = 'none';
    }
</script>
</body>
</html>
