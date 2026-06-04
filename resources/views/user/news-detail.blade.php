<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $item->title }} – Thư Viện Tạ Quang Bửu</title>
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
        .ubtn{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);border-radius:24px;padding:5px 14px 5px 5px;color:#fff;text-decoration:none;}
        .av{width:30px;height:30px;border-radius:50%;background:var(--acc);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;color:var(--dark);}
        .uname{font-size:13px;font-weight:600;}
        nav{background:var(--bd);border-bottom:3px solid var(--acc);}
        .nav{display:flex;}
        .nav a{color:rgba(255,255,255,.82);text-decoration:none;padding:13px 16px;font-size:13px;font-weight:600;letter-spacing:.4px;text-transform:uppercase;transition:all .2s;position:relative;}
        .nav a::after{content:'';position:absolute;bottom:-3px;left:50%;right:50%;height:3px;background:var(--acc);transition:all .25s;}
        .nav a:hover,.nav a.act{color:#fff;background:rgba(255,255,255,.08);}
        .nav a:hover::after,.nav a.act::after{left:0;right:0;}
        /* CONTENT */
        .wrap{max-width:860px;margin:40px auto 60px;padding:0 24px;}
        .breadcrumb{display:flex;align-items:center;gap:8px;font-size:13px;margin-bottom:20px;color:var(--gt);}
        .breadcrumb a{color:var(--bm);text-decoration:none;}
        .breadcrumb a:hover{text-decoration:underline;}
        .article{background:#fff;border-radius:16px;box-shadow:var(--sh);overflow:hidden;}
        .article-hero{width:100%;max-height:380px;object-fit:cover;display:block;}
        .article-hero-placeholder{height:220px;background:linear-gradient(135deg,var(--bd),var(--bl));display:flex;align-items:center;justify-content:center;font-size:80px;}
        .article-body{padding:36px;}
        .article-tag{display:inline-block;padding:4px 14px;border-radius:20px;font-size:12px;font-weight:700;background:#e3f2fd;color:#1565C0;margin-bottom:16px;}
        .article-title{font-size:28px;font-weight:800;line-height:1.35;margin-bottom:14px;color:var(--dark);}
        .article-meta{display:flex;align-items:center;gap:20px;font-size:13px;color:var(--gt);padding-bottom:20px;border-bottom:1px solid var(--gl);margin-bottom:28px;}
        .article-content{font-size:15.5px;line-height:1.9;color:#2c3e50;}
        .article-content p{margin-bottom:16px;}
        .back-btn{display:inline-flex;align-items:center;gap:8px;margin-top:28px;padding:10px 20px;background:var(--sky);color:var(--bm);border-radius:10px;text-decoration:none;font-size:13px;font-weight:700;transition:background .2s;}
        .back-btn:hover{background:#bbdefb;}
        /* Related */
        .related{margin-top:40px;}
        .related-title{font-size:18px;font-weight:800;margin-bottom:18px;padding-bottom:10px;border-bottom:3px solid var(--sky);}
        .related-title span{color:var(--bm);}
        .related-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;}
        .related-card{background:#fff;border-radius:12px;overflow:hidden;box-shadow:var(--sh);text-decoration:none;color:inherit;transition:transform .2s;}
        .related-card:hover{transform:translateY(-3px);}
        .related-card-img{height:100px;background:linear-gradient(135deg,var(--bd),var(--bl));display:flex;align-items:center;justify-content:center;font-size:36px;overflow:hidden;}
        .related-card-img img{width:100%;height:100px;object-fit:cover;}
        .related-card-body{padding:12px;}
        .related-card-body h4{font-size:13px;font-weight:700;line-height:1.4;margin-bottom:6px;}
        .related-card-body .date{font-size:11.5px;color:var(--gt);}
        /* Footer */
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
        .fct p .ic{color:var(--acc);}
        .fbot{background:#080f1a;padding:16px 24px;}
        .fbot-in{max-width:1200px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;}
        .fcp{color:rgba(255,255,255,.38);font-size:12.5px;}
        .fls{display:flex;gap:20px;}
        .fls a{color:rgba(255,255,255,.38);font-size:12.5px;text-decoration:none;}
        @media(max-width:768px){.related-grid{grid-template-columns:1fr;}.fin{grid-template-columns:1fr;}}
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
        <a href="{{ route('user.news') }}" class="act">📰 Tin tức</a>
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

{{-- CONTENT --}}
<div class="wrap">

    {{-- BREADCRUMB --}}
    <div class="breadcrumb">
        <a href="{{ route('user.home') }}">🏠 Trang chủ</a>
        <span>›</span>
        <a href="{{ route('user.news') }}">📰 Tin tức</a>
        <span>›</span>
        <span>{{ Str::limit($item->title, 50) }}</span>
    </div>

    {{-- BÀI VIẾT --}}
    <div class="article">

        {{-- ẢNH BÌA --}}
        @if($item->image)
            <img src="{{ asset('storage/'.$item->image) }}" class="article-hero" alt="{{ $item->title }}">
        @else
            <div class="article-hero-placeholder">{{ $item->icon ?? '📢' }}</div>
        @endif

        <div class="article-body">
            <span class="article-tag">{{ $item->tag }}</span>
            <h1 class="article-title">{{ $item->title }}</h1>
            <div class="article-meta">
                <span>📅 {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') }}</span>
                <span>🏛️ Thư Viện Tạ Quang Bửu</span>
            </div>
            <div class="article-content">
                {!! nl2br(e($item->summary)) !!}
            </div>
            <a href="{{ route('user.news') }}" class="back-btn">← Quay lại danh sách tin tức</a>
        </div>
    </div>

    {{-- TIN LIÊN QUAN --}}
    @php
        $related = DB::table('news')
            ->where('id', '!=', $item->id)
            ->orderByDesc('created_at')
            ->take(3)
            ->get();
    @endphp

    @if($related->isNotEmpty())
        <div class="related">
            <div class="related-title">📋 Tin tức <span>liên quan</span></div>
            <div class="related-grid">
                @foreach($related as $r)
                    <a href="{{ route('user.news.show', $r->id) }}" class="related-card">
                        <div class="related-card-img">
                            @if($r->image)
                                <img src="{{ asset('storage/'.$r->image) }}" alt="{{ $r->title }}">
                            @else
                                {{ $r->icon ?? '📢' }}
                            @endif
                        </div>
                        <div class="related-card-body">
                            <h4>{{ $r->title }}</h4>
                            <div class="date">📅 {{ \Carbon\Carbon::parse($r->created_at)->format('d/m/Y') }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

</div>

{{-- FOOTER --}}
<div style="height:1px;background:#dde3ea;"></div>
<footer>
    <div class="ftop">
        <div class="fin">
            <div class="fb">
                <div class="logo" style="margin-bottom:4px;">
                    <div class="lbox" style="background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.15);">📖</div>
                    <div class="ltxt"><div class="l1">Trường Cao Đẳng</div><div class="l2">Thư Viện</div><div class="l3">Tạ Quang Bửu</div></div>
                </div>
                <p>Cung cấp dịch vụ thư viện hiện đại, hỗ trợ sinh viên tra cứu, mượn trả tài liệu.</p>
                <div class="socs">
                    <a class="soc" href="#">f</a><a class="soc" href="#">▶</a>
                    <a class="soc" href="#">✉</a><a class="soc" href="#">Z</a>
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
            <div class="fls"><a href="#">Chính sách bảo mật</a><a href="#">Điều khoản sử dụng</a></div>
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
