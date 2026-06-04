@extends('librarian.layouts.main')
@section('content')
    <div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;">
        <a href="{{ route('librarian.borrowings.index') }}"
           style="background:#6c757d;color:#fff;padding:8px 16px;border-radius:8px;text-decoration:none;font-size:14px;">
            ← Quay về
        </a>
        <h1 style="font-size:24px;font-weight:800;">CHI TIẾT PHIẾU MƯỢN #{{ $borrowing->borrowingsID }}</h1>
    </div>

    <div style="background:#fff;border-radius:16px;padding:32px;max-width:900px;">

        {{-- Trạng thái --}}
        <div style="margin-bottom:24px;">
            @if($borrowing->Status == 'Chờ duyệt')
                <span style="background:#fff3cd;color:#856404;padding:8px 20px;border-radius:20px;font-size:14px;font-weight:700;">⏳ Chờ duyệt</span>
            @elseif($borrowing->Status == 'Đang mượn')
                <span style="background:#cce5ff;color:#004085;padding:8px 20px;border-radius:20px;font-size:14px;font-weight:700;">📖 Đang mượn</span>
            @elseif($borrowing->Status == 'Đã trả')
                <span style="background:#d4edda;color:#155724;padding:8px 20px;border-radius:20px;font-size:14px;font-weight:700;">✅ Đã trả</span>
            @else
                <span style="background:#fdecea;color:#e74c3c;padding:8px 20px;border-radius:20px;font-size:14px;font-weight:700;">❌ Từ chối</span>
            @endif
        </div>

        {{-- Thông tin độc giả --}}
        <div style="margin-bottom:24px;padding:20px;background:#f8f9fa;border-radius:12px;">
            <h3 style="font-size:15px;font-weight:700;color:#1a7abf;margin-bottom:12px;">👤 THÔNG TIN ĐỘC GIẢ</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:14px;">
                <div><span style="color:#999;">Họ tên:</span> <strong>{{ $borrowing->ReaderName }}</strong></div>
                <div><span style="color:#999;">Email:</span> <strong>{{ $borrowing->ReaderEmail }}</strong></div>
                <div><span style="color:#999;">Phone:</span> <strong>{{ $borrowing->ReaderPhone }}</strong></div>
            </div>
        </div>

        {{-- Thông tin sách --}}
        <div style="margin-bottom:24px;padding:20px;background:#f8f9fa;border-radius:12px;">
            <h3 style="font-size:15px;font-weight:700;color:#1a7abf;margin-bottom:12px;">📚 THÔNG TIN SÁCH</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:14px;">
                <div><span style="color:#999;">Tên sách:</span> <strong>{{ $detail->Title ?? 'N/A' }}</strong></div>
                <div><span style="color:#999;">Mã bản sao:</span> <strong style="color:#1a7abf;">{{ $detail->CopyCode ?? 'N/A' }}</strong></div>
                <div><span style="color:#999;">Tình trạng trước:</span> <strong>{{ $detail->BookConditionBefore ?? 'N/A' }}</strong></div>
                <div><span style="color:#999;">Tình trạng sau:</span> <strong>{{ $detail->BookConditionAfter ?? 'Chưa trả' }}</strong></div>
            </div>
        </div>

        {{-- Thông tin mượn --}}
        <div style="margin-bottom:24px;padding:20px;background:#f8f9fa;border-radius:12px;">
            <h3 style="font-size:15px;font-weight:700;color:#1a7abf;margin-bottom:12px;">📋 THÔNG TIN MƯỢN</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:14px;">
                <div><span style="color:#999;">Ngày mượn:</span> <strong>{{ $borrowing->borrowDate }}</strong></div>
                <div><span style="color:#999;">Hạn trả:</span> <strong>{{ $borrowing->DueDate }}</strong></div>
                <div><span style="color:#999;">Ngày trả:</span> <strong>{{ $borrowing->ReturnDate ?? 'Chưa trả' }}</strong></div>
                <div><span style="color:#999;">Thủ thư:</span> <strong>{{ $borrowing->LibrarianName ?? 'Chưa có' }}</strong></div>
            </div>
        </div>

        {{-- Buttons --}}
        <div style="display:flex;gap:12px;">
            <a href="{{ route('librarian.borrowings.edit', $borrowing->borrowingsID) }}"
               style="background:#1a7abf;color:#fff;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:700;">
                ✏️ Chỉnh sửa
            </a>
            <a href="{{ route('librarian.borrowings.index') }}"
               style="background:#6c757d;color:#fff;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:700;">
                ← Quay về
            </a>
        </div>
    </div>
@endsection
