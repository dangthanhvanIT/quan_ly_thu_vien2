<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết phiếu mượn – Thư Viện Tạ Quang Bửu</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Be Vietnam Pro',sans-serif;background:#f0f4f8;color:#1a2b3c;}
        .w{max-width:1200px;margin:0 auto;padding:0 24px;}
        header{background:linear-gradient(90deg,#0d47a1,#1976D2);position:sticky;top:0;z-index:100;box-shadow:0 2px 20px rgba(13,71,161,.4);}
        .hdr{display:flex;align-items:center;gap:20px;height:74px;}
        .logo{display:flex;align-items:center;gap:13px;text-decoration:none;}
        .lbox{width:52px;height:52px;background:#fff;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:900;color:#0d47a1;}
        .ltxt{color:#fff;}
        .ltxt .l1{font-size:10px;font-weight:500;letter-spacing:1.8px;text-transform:uppercase;opacity:.8;}
        .ltxt .l2{font-size:20px;font-weight:800;}
        .ltxt .l3{font-size:10.5px;opacity:.7;font-style:italic;}
        nav{background:#0d47a1;border-bottom:3px solid #FFC107;}
        .nav{display:flex;}
        .nav a{color:rgba(255,255,255,.82);text-decoration:none;padding:13px 16px;font-size:13px;font-weight:600;text-transform:uppercase;}
        .nav a:hover,.nav a.act{color:#fff;background:rgba(255,255,255,.08);}
    </style>
</head>
<body>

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
    </div>
</header>

<nav>
    <div class="w nav">
        <a href="{{ route('user.home') }}">🏠 Trang chủ</a>
        <a href="{{ route('user.history') }}" class="act">📅 Lịch sử</a>
    </div>
</nav>

<div style="max-width:800px;margin:40px auto;padding:0 24px;">

    {{-- Tiêu đề --}}
    <div style="display:flex;align-items:center;gap:16px;margin-bottom:28px;">
        <a href="{{ route('user.history') }}"
           style="background:#fff;border:1.5px solid #dde3ea;padding:8px 16px;border-radius:8px;text-decoration:none;color:#607d8b;font-size:13px;font-weight:600;">
            ← Quay lại
        </a>
        <h1 style="font-size:24px;font-weight:800;">Chi tiết phiếu mượn #{{ $borrowing->borrowingsID }}</h1>
    </div>

    @php
        $status = $borrowing->status ?? '';
        $statusColor = match($status) {
            'Chờ duyệt' => ['bg'=>'#fff3cd','color'=>'#856404','icon'=>'⏳'],
            'Đang mượn' => ['bg'=>'#cce5ff','color'=>'#004085','icon'=>'📖'],
'Quá hạn'   => ['bg'=>'#ffebee','color'=>'#c62828','icon'=>'🔴'],
            'Đã trả'    => ['bg'=>'#d4edda','color'=>'#155724','icon'=>'✅'],
            'Từ chối'   => ['bg'=>'#ffebee','color'=>'#b91c1c','icon'=>'❌'],
            default     => ['bg'=>'#f0f4f8','color'=>'#607d8b','icon'=>'•'],
        };
    @endphp

    {{-- Trạng thái --}}
    <div style="background:#fff;border-radius:16px;padding:24px;box-shadow:0 4px 24px rgba(21,101,192,.10);margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;">
        <div>
            <div style="font-size:13px;color:#607d8b;margin-bottom:4px;">Trạng thái phiếu</div>
            <span style="background:{{ $statusColor['bg'] }};color:{{ $statusColor['color'] }};padding:6px 16px;border-radius:20px;font-size:13px;font-weight:700;">
                {{ $statusColor['icon'] }} {{ $status }}
            </span>
        </div>
        @if($status === 'Quá hạn')
            <div style="text-align:right;">
                <div style="font-size:13px;color:#607d8b;">Tiền phạt</div>
                <div style="font-size:22px;font-weight:800;color:#c62828;">
                    {{ number_format($borrowing->fine ?? 0, 0, ',', '.') }}đ
                </div>
                <div style="font-size:11px;color:#c62828;">
                    Quá hạn {{ \Carbon\Carbon::parse($borrowing->DueDate)->diffInDays(\Carbon\Carbon::today()) }} ngày
                </div>
            </div>
        @endif
    </div>

    {{-- Thông tin phiếu mượn --}}
    <div style="background:#fff;border-radius:16px;padding:24px;box-shadow:0 4px 24px rgba(21,101,192,.10);margin-bottom:20px;">
        <h3 style="font-size:15px;font-weight:800;margin-bottom:18px;padding-bottom:10px;border-bottom:2px solid #e3f2fd;">
            📋 Thông tin phiếu mượn
        </h3>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div>
                <div style="font-size:12px;color:#607d8b;margin-bottom:4px;">Độc giả</div>
                <div style="font-size:14px;font-weight:600;">{{ $borrowing->ReaderName }}</div>
            </div>
            <div>
                <div style="font-size:12px;color:#607d8b;margin-bottom:4px;">Thủ thư duyệt</div>
                <div style="font-size:14px;font-weight:600;">{{ $borrowing->LibrarianName ?? 'Chưa duyệt' }}</div>
            </div>
            <div>
                <div style="font-size:12px;color:#607d8b;margin-bottom:4px;">Ngày mượn</div>
                <div style="font-size:14px;font-weight:600;">{{ \Carbon\Carbon::parse($borrowing->borrowDate)->format('d/m/Y') }}</div>
            </div>
            <div>
                <div style="font-size:12px;color:#607d8b;margin-bottom:4px;">Hạn trả</div>
                <div style="font-size:14px;font-weight:600;{{ $status === 'Quá hạn' ? 'color:#c62828;' : '' }}">
                    {{ \Carbon\Carbon::parse($borrowing->DueDate)->format('d/m/Y') }}
                </div>
            </div>
            <div>
                <div style="font-size:12px;color:#607d8b;margin-bottom:4px;">Ngày trả thực tế</div>
                <div style="font-size:14px;font-weight:600;">
                    {{ $borrowing->ReturnDate ? \Carbon\Carbon::parse($borrowing->ReturnDate)->format('d/m/Y') : '—' }}
                </div>
            </div>
            <div>
                <div style="font-size:12px;color:#607d8b;margin-bottom:4px;">Gia hạn</div>
                <div style="font-size:14px;font-weight:600;">
                    {{ ($borrowing->renewed ?? 0) == 1 ? '🔄 Đã gia hạn 1 lần' : 'Chưa gia hạn' }}
                </div>
            </div>
        </div>
    </div>

    {{-- Thông tin sách --}}
    <div style="background:#fff;border-radius:16px;padding:24px;box-shadow:0 4px 24px rgba(21,101,192,.10);">
        <h3 style="font-size:15px;font-weight:800;margin-bottom:18px;padding-bottom:10px;border-bottom:2px solid #e3f2fd;">
            📚 Thông tin sách
        </h3>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div>
                <div style="font-size:12px;color:#607d8b;margin-bottom:4px;">Tên sách</div>
                <div style="font-size:14px;font-weight:600;">{{ $detail->Title ?? '—' }}</div>
            </div>
            <div>
                <div style="font-size:12px;color:#607d8b;margin-bottom:4px;">Tác giả</div>
                <div style="font-size:14px;font-weight:600;">{{ $detail->Author ?? '—' }}</div>
            </div>
            <div>
                <div style="font-size:12px;color:#607d8b;margin-bottom:4px;">Mã bản sao</div>
                <div style="font-size:14px;font-weight:600;color:#1976D2;">{{ $detail->CopyCode ?? '—' }}</div>
            </div>
            <div>
                <div style="font-size:12px;color:#607d8b;margin-bottom:4px;">Tình trạng sách khi mượn</div>
                <div style="font-size:14px;font-weight:600;">{{ $detail->BookConditionBefore ?? '—' }}</div>
            </div>
            @if($status === 'Đã trả')
                <div>
                    <div style="font-size:12px;color:#607d8b;margin-bottom:4px;">Tình trạng sách khi trả</div>
                    <div style="font-size:14px;font-weight:600;">{{ $detail->BookConditionAfter ?? '—' }}</div>
                </div>
            @endif
        </div>
    </div>

</div>
</body>
</html>
