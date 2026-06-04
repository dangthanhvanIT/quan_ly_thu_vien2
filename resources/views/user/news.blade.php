<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tin tức – Thư Viện Tạ Quang Bửu</title>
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
        .layout{display:grid;grid-template-columns:1fr 300px;gap:28px;}
        .section-title{font-size:20px;font-weight:800;margin-bottom:20px;padding-bottom:10px;border-bottom:3px solid var(--sky);display:flex;align-items:center;gap:8px;}
        .section-title span{color:var(--bm);}
        /* News cards */
        .news-featured-link{text-decoration:none;color:inherit;display:block;margin-bottom:20px;}
        .news-featured{background:#fff;border-radius:16px;overflow:hidden;box-shadow:var(--sh);transition:transform .25s,box-shadow .25s;}
        .news-featured-link:hover .news-featured{transform:translateY(-4px);box-shadow:0 12px 40px rgba(21,101,192,.18);}
        .news-featured-img{background:linear-gradient(135deg,var(--bd),var(--bl));height:200px;display:flex;align-items:center;justify-content:center;font-size:64px;overflow:hidden;}
        .news-featured-img img{width:100%;height:200px;object-fit:cover;}
        .news-featured-body{padding:24px;}
        .news-tag{display:inline-block;padding:3px 12px;border-radius:20px;font-size:11px;font-weight:700;margin-bottom:10px;}
        .tag-thongbao{background:#e3f2fd;color:#1565C0;}
        .tag-sukien{background:#e8f5e9;color:#2e7d32;}
        .tag-sachmoi{background:#fff3e0;color:#e65100;}
        .tag-hoatdong{background:#f3e5f5;color:#6a1b9a;}
        .news-featured-body h2{font-size:20px;font-weight:800;margin-bottom:8px;line-height:1.4;}
        .news-featured-body p{font-size:13.5px;color:var(--gt);line-height:1.7;margin-bottom:14px;}
        .news-meta{font-size:12px;color:var(--gt);display:flex;align-items:center;gap:14px;}
        .read-more{display:inline-block;margin-top:12px;color:var(--bm);font-size:13px;font-weight:700;}
        .news-list{display:flex;flex-direction:column;gap:14px;}
        .news-card-link{text-decoration:none;color:inherit;display:block;}
        .news-card{background:#fff;border-radius:12px;padding:18px;box-shadow:var(--sh);display:flex;gap:16px;transition:all .2s;border-left:4px solid transparent;}
        .news-card-link:hover .news-card{transform:translateX(4px);border-left-color:var(--bm);}
        .news-card-img{width:80px;height:80px;border-radius:10px;background:linear-gradient(135deg,var(--bd),var(--bl));display:flex;align-items:center;justify-content:center;font-size:32px;flex-shrink:0;overflow:hidden;}
        .news-card-img img{width:80px;height:80px;object-fit:cover;border-radius:10px;}
        .news-card-body h3{font-size:14px;font-weight:700;margin-bottom:6px;line-height:1.4;}
        .news-card-body p{font-size:12.5px;color:var(--gt);line-height:1.5;margin-bottom:6px;}
        .news-card-body .meta{font-size:11.5px;color:var(--gt);}
        /* Sidebar */
        .sidebar-box{background:#fff;border-radius:14px;padding:20px;box-shadow:var(--sh);margin-bottom:20px;}
        .sidebar-box h4{font-size:14px;font-weight:800;margin-bottom:14px;padding-bottom:8px;border-bottom:2px solid var(--sky);color:var(--bd);}
        .tb-item{display:flex;align-items:flex-start;gap:10px;padding:10px 0;border-bottom:1px solid var(--gl);font-size:13px;}
        .tb-item:last-child{border-bottom:none;}
        .tb-item .dot{width:8px;height:8px;border-radius:50%;background:var(--bm);flex-shrink:0;margin-top:5px;}
        .tb-item a{color:var(--text);text-decoration:none;line-height:1.4;font-weight:500;}
        .tb-item a:hover{color:var(--bm);}
        .tb-date{font-size:11px;color:var(--gt);margin-top:3px;}
        .category-list{list-style:none;}
        .category-list li{padding:8px 0;border-bottom:1px solid var(--gl);display:flex;justify-content:space-between;align-items:center;font-size:13.5px;}
        .category-list li:last-child{border-bottom:none;}
        .category-list li a{color:var(--text);text-decoration:none;}
        .category-list li a:hover{color:var(--bm);}
        .cat-count{background:var(--sky);color:var(--bm);font-size:11px;font-weight:700;padding:2px 8px;border-radius:10px;}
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
        @media(max-width:768px){.layout{grid-template-columns:1fr;}.fin{grid-template-columns:1fr;}}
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

{{-- PAGE HERO --}}
<div class="page-hero">
    <h1>📰 Tin tức & Thông báo</h1>
    <p>Cập nhật thông tin mới nhất từ thư viện</p>
    <div class="breadcrumb">
        <a href="{{ route('user.home') }}">Trang chủ</a>
        <span>›</span>
        <span style="color:#fff;">Tin tức</span>
    </div>
</div>

<div class="wrap">
    <div class="layout">

        {{-- CỘT TRÁI --}}
        <div>
            <div class="section-title">📌 Tin <span>nổi bật</span></div>

            @if($news->isNotEmpty())

                {{-- TIN NỔI BẬT (có thể click) --}}
                <a href="{{ route('user.news.show', $news->first()->id) }}" class="news-featured-link">
                    <div class="news-featured">
                        <div class="news-featured-img">
                            @if($news->first()->image)
                                <img src="{{ asset('storage/' . $news->first()->image) }}" alt="{{ $news->first()->title }}">
                            @else
                                {{ $news->first()->icon ?? '📢' }}
                            @endif
                        </div>
                        <div class="news-featured-body">
                            <span class="news-tag tag-thongbao">{{ $news->first()->tag }}</span>
                            <h2>{{ $news->first()->title }}</h2>
                            <p>{{ $news->first()->summary }}</p>
                            <div class="news-meta">
                                <span>📅 {{ \Carbon\Carbon::parse($news->first()->created_at)->format('d/m/Y') }}</span>
                            </div>
                            <span class="read-more">Đọc thêm →</span>
                        </div>
                    </div>
                </a>

                {{-- DANH SÁCH TIN TỨC (có thể click) --}}
                @if($news->count() > 1)
                    <div class="section-title">📋 Tin tức <span>mới nhất</span></div>
                    <div class="news-list">
                        @foreach($news->skip(1) as $item)
                            <a href="{{ route('user.news.show', $item->id) }}" class="news-card-link">
                                <div class="news-card">
                                    <div class="news-card-img">
                                        @if($item->image)
                                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}">
                                        @else
                                            {{ $item->icon ?? '📢' }}
                                        @endif
                                    </div>
                                    <div class="news-card-body">
                                        <span class="news-tag tag-thongbao" style="font-size:11px;padding:2px 8px;border-radius:10px;display:inline-block;margin-bottom:6px;">
                                            {{ $item->tag }}
                                        </span>
                                        <h3>{{ $item->title }}</h3>
                                        <p>{{ Str::limit($item->summary, 100) }}</p>
                                        <div class="meta">📅 {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}</div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif

            @else
                <div style="text-align:center;padding:60px 0;color:#999;">
                    <div style="font-size:48px;margin-bottom:16px;">📭</div>
                    <div style="font-size:16px;font-weight:600;">Chưa có tin tức nào</div>
                    <div style="font-size:13px;margin-top:8px;">Admin sẽ cập nhật tin tức sớm nhất!</div>
                </div>
            @endif
        </div>

        {{-- CỘT PHẢI (SIDEBAR) --}}
        <div>
            <div class="sidebar-box">
                <h4>📌 Thông báo quan trọng</h4>
                @php
                    $latestNews = DB::table('news')->orderByDesc('created_at')->take(5)->get();
                @endphp
                @forelse($latestNews as $n)
                    <div class="tb-item">
                        <div class="dot"></div>
                        <div>
                            <a href="{{ route('user.news.show', $n->id) }}">{{ $n->title }}</a>
                            <div class="tb-date">📅 {{ \Carbon\Carbon::parse($n->created_at)->format('d/m/Y') }}</div>
                        </div>
                    </div>
                @empty
                    <p style="font-size:13px;color:#999;">Chưa có thông báo nào.</p>
                @endforelse
            </div>

            <div class="sidebar-box">
                <h4>🏷️ Danh mục tin tức</h4>
                @php
                    $tags = DB::table('news')->select('tag', DB::raw('count(*) as total'))->groupBy('tag')->get();
                @endphp
                <ul class="category-list">
                    @forelse($tags as $t)
                        <li>
                            <a href="#">{{ $t->tag }}</a>
                            <span class="cat-count">{{ $t->total }}</span>
                        </li>
                    @empty
                        <li style="color:#999;font-size:13px;">Chưa có danh mục nào.</li>
                    @endforelse
                </ul>
            </div>

            <div class="sidebar-box" style="background:linear-gradient(135deg,var(--bd),var(--bm));border-radius:14px;padding:20px;">
                <h4 style="color:#fff;border-color:rgba(255,255,255,.2);">📧 Đăng ký nhận tin</h4>
                <p style="font-size:13px;color:rgba(255,255,255,.8);margin-bottom:12px;">Nhận thông báo mới nhất từ thư viện qua email.</p>
                <input type="email" placeholder="Nhập email của bạn..."
                       style="width:100%;padding:9px 12px;border:none;border-radius:8px;font-size:13px;font-family:inherit;margin-bottom:8px;">
                <button style="width:100%;padding:9px;background:var(--acc);color:var(--dark);border:none;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;font-family:inherit;">
                    📨 Đăng ký
                </button>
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
