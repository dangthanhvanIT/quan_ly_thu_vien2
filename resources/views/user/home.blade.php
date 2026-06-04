<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thư Viện – Tạ Quang Bửu</title>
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
        body{font-family:'Be Vietnam Pro',sans-serif;color:var(--text);background:#fff;overflow-x:hidden;}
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
        .hero{background:linear-gradient(135deg,var(--bd) 0%,var(--bm) 60%,#1e88e5 100%);padding:68px 24px 90px;position:relative;overflow:hidden;}
        .hero::after{content:'';position:absolute;bottom:-1px;left:0;right:0;height:60px;background:#fff;clip-path:ellipse(55% 100% at 50% 100%);}
        .hero-in{max-width:1200px;margin:0 auto;display:flex;align-items:center;gap:60px;position:relative;}
        .htxt{flex:1;}
        .hbadge{display:inline-block;background:rgba(255,193,7,.18);border:1px solid rgba(255,193,7,.45);color:var(--acc);padding:5px 16px;border-radius:20px;font-size:12px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;margin-bottom:20px;}
        .htxt h1{font-family:'Playfair Display',serif;font-size:50px;color:#fff;line-height:1.15;margin-bottom:14px;}
        .htxt h1 span{color:var(--acc);}
        .htxt p{color:rgba(255,255,255,.65);font-size:15.5px;line-height:1.75;margin-bottom:32px;max-width:480px;}
        .hsrch{display:flex;background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 12px 40px rgba(21,101,192,.18);max-width:520px;}
        .hsrch select{border:none;outline:none;padding:0 14px;background:var(--gl);font-family:inherit;font-size:13.5px;color:var(--text);border-right:1px solid var(--gm);min-width:120px;cursor:pointer;}
        .hsrch input{flex:1;border:none;outline:none;padding:15px 14px;font-size:14px;font-family:inherit;}
        .hsrch button{background:var(--bm);color:#fff;border:none;padding:0 22px;font-size:13.5px;font-weight:700;cursor:pointer;font-family:inherit;}
        .hstats{display:flex;gap:36px;margin-top:32px;}
        .hst .n{font-size:28px;font-weight:800;color:var(--acc);}
        .hst .l{font-size:12px;color:rgba(255,255,255,.45);margin-top:3px;}
        .sbar{background:var(--gl);padding:30px 24px;}
        .sgrid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;}
        .scard{background:#fff;border-radius:var(--r);padding:20px;box-shadow:var(--sh);display:flex;align-items:center;gap:14px;transition:transform .2s;border-left:4px solid transparent;}
        .scard:hover{transform:translateY(-2px);box-shadow:var(--shl);}
        .scard.bl{border-color:var(--bm);}.scard.or{border-color:#f57c00;}.scard.gr{border-color:#2e7d32;}.scard.rd{border-color:#c62828;}
        .sico{width:50px;height:50px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;}
        .sico.bl{background:#e3f2fd;}.sico.or{background:#fff3e0;}.sico.gr{background:#e8f5e9;}.sico.rd{background:#ffebee;}
        .snum{font-size:32px;font-weight:800;line-height:1;}
        .snum.bl{color:var(--bm);}.snum.or{color:#f57c00;}.snum.gr{color:#2e7d32;}.snum.rd{color:#c62828;}
        .slbl{font-size:12.5px;color:var(--gt);margin-top:3px;font-weight:500;}
        .main{max-width:1200px;margin:0 auto;padding:52px 24px;}
        .sh2{display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:24px;}
        .stitle{font-size:22px;font-weight:800;}
        .stitle span{color:var(--bm);}
        .va{color:var(--bm);text-decoration:none;font-size:13px;font-weight:600;}
        .ctabs{display:flex;gap:8px;margin-bottom:24px;flex-wrap:wrap;}
        .ct{padding:7px 16px;border-radius:24px;font-size:13px;font-weight:600;cursor:pointer;border:2px solid var(--gm);background:#fff;color:var(--gt);transition:all .2s;font-family:inherit;}
        .ct:hover{border-color:var(--bm);color:var(--bm);}
        .ct.act{background:var(--bm);border-color:var(--bm);color:#fff;}
        .bgrid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;}
        .bcard{background:#fff;border-radius:var(--rl);overflow:hidden;box-shadow:var(--sh);transition:transform .25s,box-shadow .25s;cursor:pointer;}
        .bcard:hover{transform:translateY(-5px);box-shadow:var(--shl);}
        .bcov{height:150px;display:flex;align-items:center;justify-content:center;font-size:52px;position:relative;overflow:hidden;}
        .bcov.c1{background:linear-gradient(135deg,#e3f2fd,#90caf9);}
        .bcov.c2{background:linear-gradient(135deg,#e8f5e9,#a5d6a7);}
        .bcov.c3{background:linear-gradient(135deg,#f3e5f5,#ce93d8);}
        .bcov.c4{background:linear-gradient(135deg,#fff8e1,#ffe082);}
        .bcov.c5{background:linear-gradient(135deg,#fce4ec,#f48fb1);}
        .bcov.c6{background:linear-gradient(135deg,#e0f7fa,#80deea);}
        .bcov.c7{background:linear-gradient(135deg,#f1f8e9,#c5e1a5);}
        .bcov.c8{background:linear-gradient(135deg,#ede7f6,#b39ddb);}
        .bcov img{width:100%;height:100%;object-fit:cover;}
        .abg{position:absolute;top:10px;right:10px;padding:3px 9px;border-radius:20px;font-size:10px;font-weight:700;}
        .abg.av{background:#dcfce7;color:#15803d;}
        .abg.bw{background:#fee2e2;color:#b91c1c;}
        .abg.lt{background:#fef9c3;color:#92400e;}
        .bi{padding:15px;}
        .bi h3{font-size:13.5px;font-weight:700;line-height:1.4;margin-bottom:3px;}
        .bi h3 a{text-decoration:none;color:inherit;transition:color .2s;}
        .bi h3 a:hover{color:var(--bm);}
        .bi .au{font-size:12px;color:var(--gt);margin-bottom:8px;}
        .bcat{display:inline-block;background:#e3f2fd;color:var(--bm);padding:2px 9px;border-radius:20px;font-size:10.5px;font-weight:700;margin-bottom:9px;}
        .bf{display:flex;justify-content:space-between;align-items:center;padding-top:9px;border-top:1px solid var(--gl);}
        .brt{font-size:12px;color:var(--gt);}
        .bb{background:var(--bm);color:#fff;border:none;padding:5px 13px;border-radius:8px;font-size:11.5px;font-weight:700;cursor:pointer;font-family:inherit;}
        .bb:hover{background:var(--bd);}
        .bb.off{background:var(--gm);color:var(--gt);cursor:not-allowed;}
        .twocol{display:grid;grid-template-columns:3fr 2fr;gap:32px;margin-top:52px;}
        .ctitle{font-size:17px;font-weight:800;margin-bottom:18px;padding-bottom:10px;border-bottom:2px solid var(--sky);}
        .ctitle span{color:var(--bm);}
        .alist{display:flex;flex-direction:column;gap:10px;}
        .ai{display:flex;gap:14px;align-items:center;background:#fff;border-radius:var(--r);padding:14px 16px;box-shadow:var(--sh);transition:transform .2s;cursor:pointer;}
        .ai:hover{transform:translateX(5px);}
        .anum{width:30px;height:30px;border-radius:8px;background:var(--gl);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:800;color:var(--gt);flex-shrink:0;}
        .anum.top{background:var(--acc);color:var(--dark);}
        .aem{font-size:26px;flex-shrink:0;}
        .ainf{flex:1;}
        .ainf h4{font-size:13.5px;font-weight:700;margin-bottom:2px;}
        .ainf .am{font-size:12px;color:var(--gt);}
        .acat{padding:3px 10px;border-radius:20px;font-size:10.5px;font-weight:600;background:#e3f2fd;color:var(--bm);white-space:nowrap;}
        .qabox{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:24px;}
        .qac{background:#fff;border-radius:var(--r);padding:18px;box-shadow:var(--sh);display:flex;flex-direction:column;gap:8px;cursor:pointer;transition:all .2s;border:2px solid transparent;}
        .qac:hover{border-color:var(--bm);transform:translateY(-2px);}
        .qaem{font-size:26px;}
        .qat{font-size:13.5px;font-weight:700;}
        .qad{font-size:12px;color:var(--gt);line-height:1.4;}
        .notice{background:linear-gradient(135deg,#e3f2fd,#f0f8ff);border:1px solid #90caf9;border-radius:var(--r);padding:18px 20px;}
        .nt{font-size:14px;font-weight:700;color:var(--bd);margin-bottom:12px;}
        .ni{display:flex;gap:8px;padding:8px 0;border-bottom:1px solid rgba(21,101,192,.1);font-size:13px;}
        .ni:last-child{border:none;}
        .nd{color:var(--bm);font-weight:700;}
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
        @media(max-width:960px){
            .bgrid,.sgrid,.fin{grid-template-columns:repeat(2,1fr);}
            .twocol{grid-template-columns:1fr;}
            .hero-in{flex-direction:column;}
        }
    </style>
</head>

{{-- MODAL MƯỢN SÁCH --}}
<div id="borrowModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:16px;padding:32px;width:100%;max-width:460px;margin:0 24px;">
        <h3 style="font-size:18px;font-weight:800;margin-bottom:20px;">📚 Đăng ký mượn sách</h3>
        <div id="bookTitle" style="font-weight:700;color:#1976D2;margin-bottom:16px;"></div>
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

<script>
    var isLoggedIn = {{ Session::get('user') ? 'true' : 'false' }};
    var loginUrl = "{{ route('user.login') }}";

    function openBorrowModal(bookId, bookTitle) {
        if (!isLoggedIn) {
            window.location.href = loginUrl;
            return;
        }
        document.getElementById('bookTitle').innerText = bookTitle;
        document.getElementById('borrowModal').style.display = 'flex';
        fetch('/api/book-copies/' + bookId)
            .then(r => r.json())
            .then(copies => {
                const sel = document.getElementById('copySelect');
                sel.innerHTML = '<option value="">-- Chọn mã bản sao --</option>';
                copies.forEach(c => {
                    sel.innerHTML += `<option value="${c.CopyID}">${c.CopyCode}</option>`;
                });
            });
    }
    function closeBorrowModal() {
        document.getElementById('borrowModal').style.display = 'none';
    }
</script>

<body>

@php
    /** @var \Illuminate\Support\Collection|\stdClass[] $books */
    /** @var \Illuminate\Support\Collection|\stdClass[] $categories */
    $colorList = ['c1','c2','c3','c4','c5','c6','c7','c8'];
    $emojiList = ['💻','📐','⚙️','📊','🧪','🌍','📈','🤖','📖','🔬'];
@endphp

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
        <a href="{{ route('user.home') }}" class="act">🏠 Trang chủ</a>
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

{{-- HERO --}}
<section class="hero">
    <div class="hero-in">
        <div class="htxt">
            <div class="hbadge">✦ Thư Viện Số</div>
            <h1>Khám phá kho<br>tri thức <span>vô tận</span></h1>
            <p>Hơn {{ $books->count() > 0 ? number_format($books->count()) : '1,200' }}+ đầu sách đang chờ bạn. Mượn sách dễ dàng, quản lý thông minh.</p>
            <form class="hsrch" method="GET" action="{{ route('user.search') }}">
                <select name="type">
                    <option value="keyword">Từ khóa</option>
                    <option value="author">Tác giả</option>
                    <option value="isbn">ISBN</option>
                </select>
                <input type="text" name="keyword" placeholder="Nhập tên sách, tác giả, ISBN…">
                <button type="submit">Tìm kiếm</button>
            </form>
            <div class="hstats">
                <div class="hst"><div class="n">{{ $books->count() }}+</div><div class="l">Đầu sách</div></div>
                <div class="hst"><div class="n">{{ $categories->count() }}+</div><div class="l">Thể loại</div></div>
                <div class="hst"><div class="n">24/7</div><div class="l">Online</div></div>
            </div>
        </div>
    </div>
</section>

{{-- STATUS BAR --}}
<div class="sbar">
    <div class="w">
        <div class="sgrid">
            <div class="scard bl">
                <div class="sico bl">📚</div>
                <div><div class="snum bl">{{ $dangMuon }}</div><div class="slbl">Đang mượn</div></div>
            </div>
            <div class="scard or">
                <div class="sico or">⏰</div>
                <div><div class="snum or">{{ $sapHan }}</div><div class="slbl">Sắp đến hạn</div></div>
            </div>
            <div class="scard gr">
                <div class="sico gr">✅</div>
                <div><div class="snum gr">{{ $daTra }}</div><div class="slbl">Đã trả</div></div>
            </div>
            <div class="scard rd">
                <div class="sico rd">⚠️</div>
                <div><div class="snum rd">{{ $quaHan }}</div><div class="slbl">Quá hạn</div></div>
            </div>
        </div>
    </div>
</div>

{{-- MAIN --}}
<div class="main">

    <div class="sh2">
        <div class="stitle">Sách mới <span>nhập kho</span></div>
        <a class="va" href="#">Xem tất cả →</a>
    </div>

    {{-- TABS THỂ LOẠI --}}
    <div class="ctabs">
        <button class="ct act" onclick="filterCat(this,'all')">Tất cả</button>
        @foreach($categories as $cat)
            <button class="ct" onclick="filterCat(this,'{{ $cat->catID }}')">{{ $cat->CatName }}</button>
        @endforeach
    </div>

    {{-- LƯỚI SÁCH --}}
    <div class="bgrid" id="bookGrid">
        @forelse($books as $index => $book)
            @php
                $color = $colorList[$index % 8];
                $emoji = $emojiList[$index % 10];
                if($book->QuantityAvailable > 3) {
                    $badge = 'av'; $badgeText = 'Còn sách';
                } elseif($book->QuantityAvailable > 0) {
                    $badge = 'lt'; $badgeText = 'Còn ít';
                } else {
                    $badge = 'bw'; $badgeText = 'Hết sách';
                }
            @endphp
            <div class="bcard" data-cat="{{ $book->catID }}">
                {{-- ẢNH BÌA — click vào sẽ đến trang chi tiết --}}
                <a href="{{ route('user.book.show', $book->Book_ID) }}" style="text-decoration:none;">
                    <div class="bcov {{ $color }}">
                        @if($book->image)
                            <img src="{{ asset('storage/'.$book->image) }}" alt="{{ $book->Title }}">
                        @else
                            {{ $emoji }}
                        @endif
                        <div class="abg {{ $badge }}">{{ $badgeText }}</div>
                    </div>
                </a>
                <div class="bi">
                    {{-- TÊN SÁCH — click vào sẽ đến trang chi tiết --}}
                    <h3>
                        <a href="{{ route('user.book.show', $book->Book_ID) }}">
                            {{ $book->Title }}
                        </a>
                    </h3>
                    <div class="au">{{ $book->Author ?? 'Chưa cập nhật' }}</div>
                    <div class="bcat">{{ $book->CatName ?? 'Chưa phân loại' }}</div>
                    <div class="bf">
                        <div class="brt">📍 {{ $book->ShelfLocation ?? '---' }}</div>
                        @if($book->QuantityAvailable > 0)
                            <button class="bb" onclick="openBorrowModal({{ $book->Book_ID }}, '{{ addslashes($book->Title) }}')">Mượn</button>
                        @else
                            <button class="bb off" disabled>Hết</button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--gt);">
                <div style="font-size:48px;margin-bottom:16px;">📭</div>
                <div style="font-size:16px;font-weight:600;">Chưa có sách nào trong hệ thống</div>
            </div>
        @endforelse
    </div>

    {{-- TWO COLUMNS --}}
    <div class="twocol">
        <div>
            <div class="ctitle">Sách được mượn <span>nhiều nhất</span></div>
            <div class="alist">
                @forelse($books->take(5) as $index => $book)
                    @php $emoji = $emojiList[$index % 10]; @endphp
                    {{-- click vào item danh sách cũng dẫn đến chi tiết --}}
                    <a href="{{ route('user.book.show', $book->Book_ID) }}" style="text-decoration:none;color:inherit;">
                        <div class="ai">
                            <div class="anum {{ $index < 3 ? 'top' : '' }}">{{ $index + 1 }}</div>
                            <div class="aem">{{ $emoji }}</div>
                            <div class="ainf">
                                <h4>{{ $book->Title }}</h4>
                                <div class="am">{{ $book->Author ?? 'Chưa cập nhật' }}</div>
                            </div>
                            <div class="acat">{{ $book->CatName ?? '---' }}</div>
                        </div>
                    </a>
                @empty
                    <div style="text-align:center;padding:20px;color:var(--gt)">Chưa có dữ liệu</div>
                @endforelse
            </div>
        </div>
        <div>
            <div class="ctitle">Thao tác <span>nhanh</span></div>
            <div class="qabox">
                <a href="{{ route('user.history') }}" class="qac" style="text-decoration:none;color:inherit;">
                    <div class="qaem">📋</div>
                    <div class="qat">Lịch sử mượn</div>
                    <div class="qad">Xem toàn bộ lịch sử mượn trả</div>
                </a>
                <div class="qac"><div class="qaem">🔖</div><div class="qat">Yêu thích</div><div class="qad">Danh sách sách đã lưu</div></div>
                <div class="qac"><div class="qaem">🔄</div><div class="qat">Gia hạn</div><div class="qad">Gia hạn sách đang mượn</div></div>
                <div class="qac"><div class="qaem">📩</div><div class="qat">Đặt trước</div><div class="qad">Đặt sách hiện đang hết</div></div>
            </div>
            <div class="ctitle">Thông báo <span>mới</span></div>
            <div class="notice">
                <div class="nt">📢 Thông báo thư viện</div>
                <div class="ni"><span class="nd">•</span>Thư viện mở cửa T2–T7: 7:30–18:00</div>
                @if($sapHan > 0)
                    <div class="ni"><span class="nd">•</span>⚠️ Bạn có {{ $sapHan }} sách sắp đến hạn trả!</div>
                @endif
                @if($quaHan > 0)
                    <div class="ni"><span class="nd">•</span>🚨 Bạn có {{ $quaHan }} sách đã quá hạn!</div>
                @endif
                <div class="ni"><span class="nd">•</span>Tuần lễ đọc sách 2026 – từ 20 đến 26/5</div>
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
    function filterCat(el, catId) {
        document.querySelectorAll('.ct').forEach(t => t.classList.remove('act'));
        el.classList.add('act');
        document.querySelectorAll('.bcard').forEach(card => {
            if (catId === 'all' || card.dataset.cat == catId) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }
    document.querySelectorAll('.lbtn').forEach(b => {
        b.addEventListener('click', () => {
            document.querySelectorAll('.lbtn').forEach(x => x.classList.remove('act'));
            b.classList.add('act');
        });
    });
</script>
</body>
</html>
