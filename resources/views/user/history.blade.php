<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử mượn sách – Thư Viện Tạ Quang Bửu</title>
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

        /* Nút gia hạn */
        .btn-renew{
            background:#1976D2;color:#fff;border:none;
            padding:5px 13px;border-radius:8px;
            font-size:12px;font-weight:700;cursor:pointer;
            font-family:inherit;transition:background .2s;
            white-space:nowrap;
        }
        .btn-renew:hover{background:#0d47a1;}
        .badge-renewed{
            background:#e3f2fd;color:#1565C0;
            padding:3px 10px;border-radius:20px;
            font-size:11px;font-weight:700;white-space:nowrap;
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
        <a href="{{ route('user.search') }}">🔍 Tìm kiếm</a>
        <a href="{{ route('user.services') }}">📦 Dịch vụ</a>
        <a href="{{ route('user.news') }}">📰 Tin tức</a>
        <a href="{{ route('user.history') }}" class="act">📅 Lịch sử</a>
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

{{-- NỘI DUNG CHÍNH --}}
<div style="max-width:1100px;margin:40px auto;padding:0 24px;">

    {{-- Tiêu đề --}}
    <div style="margin-bottom:28px;">
        <h1 style="font-size:26px;font-weight:800;color:#0d1b2a;">📚 Lịch sử mượn sách</h1>
        <p style="color:#607d8b;margin-top:6px;font-size:14px;">Toàn bộ phiếu mượn của bạn</p>
    </div>

    {{-- Thông báo --}}
    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-weight:600;">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div style="background:#fee2e2;color:#b91c1c;padding:12px 16px;border-radius:8px;margin-bottom:16px;font-weight:600;">
            ❌ {{ session('error') }}
        </div>
    @endif

    {{-- Ghi chú gia hạn --}}
    <div style="background:#e3f2fd;border:1px solid #90caf9;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#1565C0;">
        💡 <strong>Lưu ý:</strong> Mỗi sách chỉ được gia hạn <strong>1 lần</strong>, gia hạn thêm <strong>7 ngày</strong> kể từ ngày hết hạn.
    </div>

    {{-- Bảng --}}
    <div style="overflow-x:auto;background:#fff;border-radius:16px;box-shadow:0 4px 24px rgba(21,101,192,.10);">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
            <tr style="background:#1565C0;color:#fff;">
                <th style="padding:14px 16px;font-size:12px;text-align:left;font-weight:700;letter-spacing:.5px;">MÃ PHIẾU</th>
                <th style="padding:14px 16px;font-size:12px;text-align:left;font-weight:700;letter-spacing:.5px;">TÊN SÁCH</th>
                <th style="padding:14px 16px;font-size:12px;text-align:left;font-weight:700;letter-spacing:.5px;">MÃ BẢN SAO</th>
                <th style="padding:14px 16px;font-size:12px;text-align:left;font-weight:700;letter-spacing:.5px;">NGÀY MƯỢN</th>
                <th style="padding:14px 16px;font-size:12px;text-align:left;font-weight:700;letter-spacing:.5px;">HẠN TRẢ</th>
                <th style="padding:14px 16px;font-size:12px;text-align:center;font-weight:700;letter-spacing:.5px;">TÌNH TRẠNG</th>
                <th style="padding:14px 16px;font-size:12px;text-align:center;font-weight:700;letter-spacing:.5px;">GIA HẠN</th>
                <th style="padding:14px 16px;font-size:12px;text-align:center;font-weight:700;letter-spacing:.5px;">CHI TIẾT</th>
            </tr>
            </thead>
            <tbody>
            @forelse($borrowings as $b)
                @php
                    $status = $b->status ?? $b->Status ?? '';
                    $renewed = $b->renewed ?? 0;
                    $isOverdue = $status === 'Quá hạn';
                    $canRenew = $status === 'Đang mượn'
                        && \Carbon\Carbon::parse($b->DueDate)->lt(\Carbon\Carbon::today()) == false
                        && $renewed == 0;
                @endphp
                <tr style="border-top:1px solid #eef2f7;{{ $loop->even ? 'background:#f8fafc;' : '' }}">

                    <td style="padding:13px 16px;font-size:13px;font-weight:700;color:#1565C0;">
                        #{{ $b->borrowingsID }}
                    </td>

                    <td style="padding:13px 16px;font-size:13px;font-weight:600;max-width:240px;">
                        <div style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $b->BookTitle }}">
                            {{ $b->BookTitle }}
                        </div>
                    </td>

                    <td style="padding:13px 16px;font-size:12px;color:#1976D2;font-weight:600;">
                        {{ $b->CopyCode }}
                    </td>

                    <td style="padding:13px 16px;font-size:13px;color:#455a64;">
                        {{ \Carbon\Carbon::parse($b->borrowDate)->format('d/m/Y') }}
                    </td>

                    <td style="padding:13px 16px;font-size:13px;{{ $isOverdue ? 'color:#c62828;font-weight:700;' : 'color:#455a64;' }}">
                        {{ \Carbon\Carbon::parse($b->DueDate)->format('d/m/Y') }}
                        @if($isOverdue)
                            <span style="font-size:11px;background:#ffebee;color:#c62828;padding:1px 6px;border-radius:10px;margin-left:4px;">Quá hạn</span>
                        @endif
                        @if($renewed == 1)
                            <br>
                            <span style="font-size:10.5px;color:#1976D2;">🔄 Đã gia hạn</span>
                        @endif
                    </td>

                    <td style="padding:13px 16px;text-align:center;">
                        @if($status === 'Chờ duyệt')
                            <span style="background:#fff3cd;color:#856404;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:600;">⏳ Chờ duyệt</span>
                        @elseif($status === 'Đang mượn')
                            <span style="background:#cce5ff;color:#004085;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:600;">📖 Đang mượn</span>
                        @elseif($status === 'Quá hạn')
                            <span style="background:#ffebee;color:#c62828;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:600;">🔴 Quá hạn</span>
                        @elseif($status === 'Đã trả')
                            <span style="background:#d4edda;color:#155724;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:600;">✅ Đã trả</span>
                        @elseif($status === 'Từ chối')
                            <span style="background:#ffebee;color:#b91c1c;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:600;">❌ Từ chối</span>
                        @endif
                    </td>

                    <td style="padding:13px 16px;text-align:center;">
                        @if($canRenew)
                            <form method="POST" action="{{ route('user.borrow.renew', $b->borrowingsID) }}"
                                  onsubmit="return confirm('Gia hạn thêm 7 ngày cho sách này?')">
                                @csrf
                                <button type="submit" class="btn-renew">🔄 Gia hạn</button>
                            </form>
                        @elseif($status === 'Quá hạn')
                            <span style="color:#c62828;font-size:11.5px;font-weight:600;">
                            ⚠️ Quá hạn {{ \Carbon\Carbon::parse($b->DueDate)->diffInDays(\Carbon\Carbon::today()) }} ngày<br>
                            <small>Phạt: {{ number_format(($b->fine ?? 0), 0, ',', '.') }}đ</small>
                        </span>
                        @elseif($renewed == 1)
                            <span class="badge-renewed">✔ Đã gia hạn</span>
                        @else
                            <span style="color:#aaa;font-size:12px;">—</span>
                        @endif
                    </td>

                    <td style="padding:13px 16px;text-align:center;">
                        <a href="{{ route('user.history.show', $b->borrowingsID) }}"
                           style="background:#e3f2fd;color:#1565C0;padding:5px 12px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;">
                            🔍 Xem
                        </a>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="8" style="padding:60px;text-align:center;color:#90a4ae;">
                        <div style="font-size:48px;margin-bottom:12px;">📭</div>
                        <div style="font-size:15px;font-weight:600;margin-bottom:16px;">Bạn chưa có lịch sử mượn sách nào</div>
                        <a href="{{ route('user.search') }}"
                           style="display:inline-block;background:#1565C0;color:#fff;padding:10px 24px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;">
                            🔍 Tìm sách để mượn
                        </a>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>


    {{-- Phân trang --}}
    @if($borrowings->hasPages())
        <div style="margin-top:20px;">{{ $borrowings->links() }}</div>
    @endif

</div>

{{-- FOOTER --}}
<div style="height:1px;background:#dde3ea;margin-top:60px;"></div>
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
    document.querySelectorAll('.lbtn').forEach(b => {
        b.addEventListener('click', () => {
            document.querySelectorAll('.lbtn').forEach(x => x.classList.remove('act'));
            b.classList.add('act');
        });
    });
</script>
</body>
</html>
