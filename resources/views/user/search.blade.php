<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm kiếm – Thư Viện Tạ Quang Bửu</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root{
            --bd:#0d47a1;--bm:#1976D2;--bl:#42a5f5;--sky:#e3f2fd;
            --acc:#FFC107;--acl:#FFD54F;--dark:#0d1b2a;--navy:#102a43;
            --gl:#f0f4f8;--gm:#dde3ea;--gt:#607d8b;--text:#1a2b3c;
            --sh:0 4px 24px rgba(21,101,192,.10);--shl:0 12px 40px rgba(21,101,192,.18);
            --r:12px;--rl:20px;
        }
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Be Vietnam Pro',sans-serif;color:var(--text);background:#fff;}
        .w{max-width:1200px;margin:0 auto;padding:0 24px;}
        .topbar{background:var(--dark);color:rgba(255,255,255,.7);font-size:12.5px;padding:7px 0;}
        .topbar .w{display:flex;justify-content:space-between;align-items:center;}
        .topbar a{color:rgba(255,255,255,.7);text-decoration:none;margin-left:18px;}
        .topbar a:hover{color:var(--acc);}
        .lbtn{background:none;border:1px solid rgba(255,255,255,.3);color:rgba(255,255,255,.7);padding:2px 10px;border-radius:4px;font-size:11.5px;cursor:pointer;font-family:inherit;margin-left:6px;}
        .lbtn.act{background:var(--acc);border-color:var(--acc);color:var(--dark);}
        header{background:linear-gradient(90deg,var(--bd) 0%,var(--bm) 100%);position:sticky;top:0;z-index:100;box-shadow:0 2px 20px rgba(13,71,161,.4);}
        .hdr{display:flex;align-items:center;gap:20px;height:74px;}
        .logo{display:flex;align-items:center;gap:13px;text-decoration:none;flex-shrink:0;}
        .lbox{width:52px;height:52px;background:#fff;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:900;color:var(--bd);}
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
        .ubtn{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);border-radius:24px;padding:5px 14px 5px 5px;color:#fff;text-decoration:none;}
        .av{width:30px;height:30px;border-radius:50%;background:var(--acc);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;color:var(--dark);}
        .uname{font-size:13px;font-weight:600;}
        nav{background:var(--bd);border-bottom:3px solid var(--acc);}
        .nav{display:flex;}
        .nav a{color:rgba(255,255,255,.82);text-decoration:none;padding:13px 16px;font-size:13px;font-weight:600;letter-spacing:.4px;text-transform:uppercase;transition:all .2s;position:relative;}
        .nav a::after{content:'';position:absolute;bottom:-3px;left:50%;right:50%;height:3px;background:var(--acc);transition:all .25s;}
        .nav a:hover,.nav a.act{color:#fff;background:rgba(255,255,255,.08);}
        .nav a:hover::after,.nav a.act::after{left:0;right:0;}

        /* SEARCH HERO */
        .search-hero{background:linear-gradient(135deg,var(--bd),var(--bm));padding:36px 24px;}
        .search-hero h2{font-size:26px;font-weight:800;color:#fff;margin-bottom:16px;}
        .big-search{display:flex;background:#fff;border-radius:14px;overflow:hidden;box-shadow:var(--shl);max-width:700px;}
        .big-search select{border:none;outline:none;padding:0 16px;background:var(--gl);font-family:inherit;font-size:14px;color:var(--text);border-right:1px solid var(--gm);min-width:130px;cursor:pointer;}
        .big-search input{flex:1;border:none;outline:none;padding:16px;font-size:14.5px;font-family:inherit;}
        .big-search button{background:var(--acc);color:var(--dark);border:none;padding:0 28px;font-size:14px;font-weight:700;cursor:pointer;font-family:inherit;}

        /* LAYOUT */
        .search-page{max-width:1200px;margin:0 auto;padding:32px 24px;}
        .search-layout{display:grid;grid-template-columns:260px 1fr;gap:24px;}

        /* FILTER */
        .filter-box{background:#fff;border-radius:var(--r);box-shadow:var(--sh);padding:22px;height:fit-content;position:sticky;top:90px;}
        .filter-box h3{font-size:15px;font-weight:800;margin-bottom:18px;padding-bottom:10px;border-bottom:2px solid var(--sky);}
        .filter-section{margin-bottom:20px;}
        .filter-section h4{font-size:12px;font-weight:700;color:var(--gt);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;}
        .fcheck{display:flex;align-items:center;gap:8px;margin-bottom:8px;cursor:pointer;font-size:13.5px;}
        .fcheck input[type=radio],.fcheck input[type=checkbox]{accent-color:var(--bm);width:15px;height:15px;}
        .filter-reset{width:100%;padding:10px;background:var(--gl);border:none;border-radius:8px;font-size:13px;font-weight:600;color:var(--gt);cursor:pointer;font-family:inherit;margin-top:4px;}
        .filter-reset:hover{background:var(--sky);color:var(--bm);}

        /* RESULTS */
        .results-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;}
        .results-count{font-size:14px;color:var(--gt);}
        .results-count strong{color:var(--text);}
        .sort-select{border:2px solid var(--gm);border-radius:8px;padding:7px 12px;font-family:inherit;font-size:13px;outline:none;cursor:pointer;}
        .bgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;}
        .bcard{background:#fff;border-radius:var(--rl);overflow:hidden;box-shadow:var(--sh);transition:transform .25s,box-shadow .25s;cursor:pointer;}
        .bcard:hover{transform:translateY(-5px);box-shadow:var(--shl);}
        .bcov{height:150px;display:flex;align-items:center;justify-content:center;font-size:52px;position:relative;overflow:hidden;}
        .bcov.c1{background:linear-gradient(135deg,#e3f2fd,#90caf9);}
        .bcov.c2{background:linear-gradient(135deg,#e8f5e9,#a5d6a7);}
        .bcov.c3{background:linear-gradient(135deg,#f3e5f5,#ce93d8);}
        .bcov.c4{background:linear-gradient(135deg,#fff8e1,#ffe082);}
        .bcov.c5{background:linear-gradient(135deg,#fce4ec,#f48fb1);}
        .bcov.c6{background:linear-gradient(135deg,#e0f7fa,#80deea);}
        .bcov img{width:100%;height:100%;object-fit:cover;}
        .abg{position:absolute;top:10px;right:10px;padding:3px 9px;border-radius:20px;font-size:10px;font-weight:700;}
        .abg.av{background:#dcfce7;color:#15803d;}
        .abg.bw{background:#fee2e2;color:#b91c1c;}
        .abg.lt{background:#fef9c3;color:#92400e;}
        .bi{padding:15px;}
        .bi h3{font-size:13.5px;font-weight:700;line-height:1.4;margin-bottom:3px;}
        .bi .au{font-size:12px;color:var(--gt);margin-bottom:8px;}
        .bcat{display:inline-block;background:#e3f2fd;color:var(--bm);padding:2px 9px;border-radius:20px;font-size:10.5px;font-weight:700;margin-bottom:9px;}
        .bf{display:flex;justify-content:space-between;align-items:center;padding-top:9px;border-top:1px solid var(--gl);}
        .brt{font-size:12px;color:var(--gt);}
        .bb{background:var(--bm);color:#fff;border:none;padding:5px 13px;border-radius:8px;font-size:11.5px;font-weight:700;cursor:pointer;font-family:inherit;}
        .bb:hover{background:var(--bd);}
        .bb.off{background:var(--gm);color:var(--gt);cursor:not-allowed;}
        .bb.login{background:var(--acc);color:var(--dark);text-decoration:none;display:inline-block;padding:5px 13px;border-radius:8px;font-size:11.5px;font-weight:700;}

        /* ALERT */
        .alert{padding:13px 16px;border-radius:10px;margin-bottom:16px;font-weight:600;font-size:14px;}
        .alert-success{background:#dcfce7;color:#15803d;}
        .alert-error{background:#fee2e2;color:#b91c1c;}

        /* PAGINATION */
        .pagination-wrap{display:flex;justify-content:center;gap:8px;margin-top:32px;flex-wrap:wrap;}
        .pagination-wrap a,.pagination-wrap span{padding:8px 14px;border-radius:8px;font-size:13.5px;font-weight:600;text-decoration:none;border:2px solid var(--gm);color:var(--gt);}
        .pagination-wrap a:hover{border-color:var(--bm);color:var(--bm);}
        .pagination-wrap .active{background:var(--bm);border-color:var(--bm);color:#fff;}

        /* EMPTY */
        .empty-state{text-align:center;padding:60px 20px;color:var(--gt);}
        .empty-state .em{font-size:60px;margin-bottom:16px;}
        .empty-state h3{font-size:18px;font-weight:700;margin-bottom:8px;color:var(--text);}

        /* FOOTER */
        .ftop{background:var(--navy);padding:52px 24px 36px;border-top:4px solid var(--bl);}
        .fin{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:2fr 1fr 1fr 1.5fr;gap:44px;}
        .fb p{color:rgba(255,255,255,.5);font-size:13px;line-height:1.75;margin-top:14px;max-width:270px;}
        .socs{display:flex;gap:10px;margin-top:18px;}
        .soc{width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.65);font-size:15px;text-decoration:none;border:1px solid rgba(255,255,255,.1);}
        .soc:hover{background:var(--bm);color:#fff;}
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
        .fls a:hover{color:var(--bl);}

        @media(max-width:960px){
            .search-layout{grid-template-columns:1fr;}
            .bgrid{grid-template-columns:repeat(2,1fr);}
            .fin{grid-template-columns:repeat(2,1fr);}
        }
    </style>
</head>
<body>

@php $colorList = ['c1','c2','c3','c4','c5','c6']; @endphp
@php $emojiList = ['💻','📐','⚙️','📊','🧪','🌍','📈','🤖','📖','🔬']; @endphp

{{-- TOPBAR --}}
<div class="topbar">
    <div class="w">
        <span>📚 Chào mừng đến Thư Viện – Tạ Quang Bửu</span>
        <div style="display:flex;align-items:center;">
            <a href="{{ route('user.home') }}">Trang chủ</a>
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
        <form method="GET" action="{{ route('user.search') }}" style="flex:1;display:flex;max-width:500px;">
            <div class="hs" style="width:100%">
                <input type="text" name="keyword" placeholder="Tìm sách, tác giả…" value="{{ $keyword }}">
                <button type="submit">🔍 Tìm</button>
            </div>
        </form>
        <div class="hact">
            @if(Session::get('user'))
                <a class="ubtn" href="#">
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

{{-- NAV --}}
<nav>
    <div class="w nav">
        <a href="{{ route('user.home') }}">🏠 Trang chủ</a>
        <a href="{{ route('user.search') }}" class="act">🔍 Tìm kiếm</a>
        <a href="{{ route('user.services') }}">📦 Dịch vụ</a>
        <a href="{{ route('user.news') }}">📰 Tin tức</a>
        <a href="{{ route('user.history') }}">📅 Lịch sử</a>
        <a href="{{ route('user.help') }}">❓ Trợ giúp</a>
        <a href="{{ route('user.contact') }}">📞 Liên hệ</a>
        @if(Session::get('user'))
            <form method="POST" action="{{ route('user.logout') }}" style="display:inline;margin-left:auto">
                @csrf
                <button type="submit" style="background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.3);color:#fff;padding:13px 16px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;text-transform:uppercase;">
                    🚪 Đăng xuất
                </button>
            </form>
        @endif
    </div>
</nav>

{{-- SEARCH HERO --}}
<div class="search-hero">
    <div class="w">
        <h2>🔍 Tìm kiếm sách</h2>
        <form method="GET" action="{{ route('user.search') }}">
            <div class="big-search">
                <select name="type">
                    <option value="keyword">Từ khóa</option>
                    <option value="author">Tác giả</option>
                    <option value="title">Tên sách</option>
                </select>
                <input type="text" name="keyword" placeholder="Nhập tên sách, tác giả…" value="{{ $keyword }}">
                <button type="submit">Tìm kiếm</button>
            </div>
        </form>
    </div>
</div>

{{-- MAIN --}}
<div class="search-page">
    <div class="search-layout">

        {{-- BỘ LỌC --}}
        <form method="GET" action="{{ route('user.search') }}" id="filterForm">
            <input type="hidden" name="keyword" value="{{ $keyword }}">
            <div class="filter-box">
                <h3>🎛️ Bộ lọc</h3>

                <div class="filter-section">
                    <h4>Thể loại</h4>
                    <label class="fcheck">
                        <input type="radio" name="catID" value="" {{ !$catID ? 'checked' : '' }} onchange="this.form.submit()"> Tất cả
                    </label>
                    @foreach($categories as $cat)
                        <label class="fcheck">
                            <input type="radio" name="catID" value="{{ $cat->catID }}"
                                   {{ $catID == $cat->catID ? 'checked' : '' }}
                                   onchange="this.form.submit()">
                            {{ $cat->CatName }}
                        </label>
                    @endforeach
                </div>

                <div class="filter-section">
                    <h4>Trạng thái</h4>
                    <label class="fcheck">
                        <input type="radio" name="status" value="" {{ !$status ? 'checked' : '' }} onchange="this.form.submit()"> Tất cả
                    </label>
                    <label class="fcheck">
                        <input type="radio" name="status" value="available" {{ $status=='available' ? 'checked' : '' }} onchange="this.form.submit()"> ✅ Còn sách
                    </label>
                    <label class="fcheck">
                        <input type="radio" name="status" value="unavailable" {{ $status=='unavailable' ? 'checked' : '' }} onchange="this.form.submit()"> ❌ Hết sách
                    </label>
                </div>

                <a href="{{ route('user.search') }}" class="filter-reset" style="display:block;text-align:center;text-decoration:none;">↺ Xóa bộ lọc</a>
            </div>
        </form>

        {{-- KẾT QUẢ --}}
        <div>
            {{-- THÔNG BÁO --}}
            @if(session('error'))
                <div class="alert alert-error">⚠️ {{ session('error') }}</div>
            @endif
            @if(session('success'))
                <div class="alert alert-success">✅ {{ session('success') }}</div>
            @endif

            <div class="results-header">
                <div class="results-count">
                    Tìm thấy <strong>{{ $books->total() }} kết quả</strong>
                    @if($keyword) cho "<strong>{{ $keyword }}</strong>" @endif
                </div>
                <form method="GET" action="{{ route('user.search') }}">
                    <input type="hidden" name="keyword" value="{{ $keyword }}">
                    <input type="hidden" name="catID" value="{{ $catID }}">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <select name="sort" class="sort-select" onchange="this.form.submit()">
                        <option value="newest" {{ $sort=='newest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="az" {{ $sort=='az' ? 'selected' : '' }}>Tên A–Z</option>
                        <option value="available" {{ $sort=='available' ? 'selected' : '' }}>Còn nhiều nhất</option>
                    </select>
                </form>
            </div>

            <div class="bgrid">
                @forelse($books as $index => $book)
                    @php
                        $color = $colorList[$index % 6];
                        $emoji = $emojiList[$index % 10];
                        if($book->QuantityAvailable > 3){ $badge='av'; $badgeText='Còn sách'; }
                        elseif($book->QuantityAvailable > 0){ $badge='lt'; $badgeText='Còn ít'; }
                        else{ $badge='bw'; $badgeText='Hết sách'; }

                        // Lấy bản sao còn khả dụng đầu tiên của sách này
                        $firstCopy = DB::table('book_copy')
                            ->where('Book_ID', $book->Book_ID)
                            ->where('Status', 'Còn sách')
                            ->first();
                    @endphp
                    <div class="bcard">
                        <div class="bcov {{ $color }}">
                            @if($book->image)
                                <img src="{{ asset('storage/'.$book->image) }}" alt="{{ $book->Title }}">
                            @else
                                {{ $emoji }}
                            @endif
                            <div class="abg {{ $badge }}">{{ $badgeText }}</div>
                        </div>
                        <div class="bi">
                            <h3>{{ $book->Title }}</h3>
                            <div class="au">{{ $book->Author ?? 'Chưa cập nhật' }}</div>
                            <div class="bcat">{{ $book->CatName ?? 'Chưa phân loại' }}</div>
                            <div class="bf">
                                <div class="brt">📍 {{ $book->ShelfLocation ?? '---' }}</div>

                                {{-- ===== FIX: NÚT MƯỢN ===== --}}
                                @if($firstCopy)
                                    @if(Session::get('user'))
                                        {{-- Đã đăng nhập → cho mượn --}}
                                        <form action="{{ route('user.borrow.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="copy_id" value="{{ $firstCopy->CopyID }}">
                                            <button type="submit" class="bb"
                                                    onclick="return confirm('Bạn muốn mượn sách \'{{ addslashes($book->Title) }}\'?')">
                                                Mượn
                                            </button>
                                        </form>
                                    @else
                                        {{-- Chưa đăng nhập → chuyển sang trang login --}}
                                        <a href="{{ route('user.login') }}" class="bb login">Đăng nhập</a>
                                    @endif
                                @else
                                    {{-- Hết bản sao khả dụng --}}
                                    <button class="bb off" disabled>Hết</button>
                                @endif
                                {{-- ===== END FIX ===== --}}

                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state" style="grid-column:1/-1">
                        <div class="em">🔍</div>
                        <h3>Không tìm thấy sách nào</h3>
                        <p>Thử tìm với từ khóa khác hoặc xóa bộ lọc</p>
                    </div>
                @endforelse
            </div>

            {{-- PAGINATION --}}
            @if($books->lastPage() > 1)
                <div class="pagination-wrap">
                    @if($books->onFirstPage())
                        <span>‹ Trước</span>
                    @else
                        <a href="{{ $books->appends(request()->query())->previousPageUrl() }}">‹ Trước</a>
                    @endif

                    @for($i = 1; $i <= $books->lastPage(); $i++)
                        @if($i == $books->currentPage())
                            <span class="active">{{ $i }}</span>
                        @else
                            <a href="{{ $books->appends(request()->query())->url($i) }}">{{ $i }}</a>
                        @endif
                    @endfor

                    @if($books->hasMorePages())
                        <a href="{{ $books->appends(request()->query())->nextPageUrl() }}">Tiếp ›</a>
                    @else
                        <span>Tiếp ›</span>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

{{-- FOOTER --}}
<div style="height:1px;background:var(--gm)"></div>
<footer>
    <div class="ftop">
        <div class="fin">
            <div class="fb">
                <div class="logo">
                    <div class="lbox" style="background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.15);">📖</div>
                    <div class="ltxt"><div class="l1">Trường Cao Đẳng</div><div class="l2">Thư Viện</div><div class="l3">Tạ Quang Bửu</div></div>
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
                    <li><a href="{{ route('user.search') }}">Tra cứu tài liệu</a></li>
                    <li><a href="#">Không gian học tập</a></li>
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
            <div class="fcp">© 2026 Thư Viện – Tạ Quang Bửu. Bản quyền thuộc về nhà trường.</div>
            <div class="fls">
                <a href="#">Chính sách bảo mật</a>
                <a href="#">Điều khoản sử dụng</a>
                <a href="#">Liên hệ</a>
            </div>
        </div>
    </div>
</footer>

</body>
</html>
