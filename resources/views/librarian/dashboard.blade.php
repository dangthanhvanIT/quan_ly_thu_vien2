@extends('librarian.layouts.main')
@section('content')
    <h1 style="font-size:26px;font-weight:800;margin-bottom:28px;">TRANG CHỦ THỦ THƯ</h1>

    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:32px;">
        <div style="background:#fff;border-radius:16px;padding:24px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,0.06);">
            <div style="font-size:36px;margin-bottom:8px;">⏳</div>
            <div style="font-size:32px;font-weight:800;color:#f39c12;">{{ $choDuyet }}</div>
            <div style="color:#999;font-size:14px;margin-top:4px;">Chờ duyệt</div>
        </div>
        <div style="background:#fff;border-radius:16px;padding:24px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,0.06);">
            <div style="font-size:36px;margin-bottom:8px;">📖</div>
            <div style="font-size:32px;font-weight:800;color:#1a7abf;">{{ $dangMuon }}</div>
            <div style="color:#999;font-size:14px;margin-top:4px;">Đang mượn</div>
        </div>
        <div style="background:#fff;border-radius:16px;padding:24px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,0.06);">
            <div style="font-size:36px;margin-bottom:8px;">✅</div>
            <div style="font-size:32px;font-weight:800;color:#27ae60;">{{ $daTraHom }}</div>
            <div style="color:#999;font-size:14px;margin-top:4px;">Đã trả</div>
        </div>
    </div>

    <a href="{{ route('librarian.borrowings.index') }}"
       style="background:#1a7abf;color:#fff;padding:14px 28px;border-radius:10px;text-decoration:none;font-weight:700;font-size:15px;">
        📋 Xem danh sách mượn sách
    </a>
@endsection
