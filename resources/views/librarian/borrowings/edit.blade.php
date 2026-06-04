@extends('librarian.layouts.main')

@section('content')

    <div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;">
        <a href="{{ route('librarian.borrowings.index') }}"
           style="background:#6c757d;color:#fff;padding:8px 16px;border-radius:8px;text-decoration:none;font-size:14px;">
            ← Quay về
        </a>
        <h1 style="font-size:24px;font-weight:800;">CHỈNH SỬA PHIẾU MƯỢN</h1>
    </div>

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:12px;border-radius:8px;margin-bottom:16px;">{{ session('success') }}</div>
    @endif

    <div style="background:#fff;border-radius:16px;padding:32px;max-width:900px;">
        <form method="POST" action="{{ route('librarian.borrowings.update', $borrowing->borrowingsID) }}">
            @csrf
            @method('PUT')

            {{-- Độc giả + Thủ thư --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                <div>
                    <label style="font-size:13px;font-weight:600;color:#666;display:block;margin-bottom:6px;">ĐỘC GIẢ</label>
                    <input type="text"
                           value="{{ $borrowing->ReaderName }}"
                           disabled
                           style="width:100%;padding:12px;border:1.5px solid #eee;border-radius:10px;background:#f9f9f9;">
                </div>
                <div>
                    <label style="font-size:13px;font-weight:600;color:#666;display:block;margin-bottom:6px;">THỦ THƯ</label>
                    <input type="text"
                           value="{{ $borrowing->LibrarianName ?? 'Chưa xác định' }}"
                           disabled
                           style="width:100%;padding:12px;border:1.5px solid #eee;border-radius:10px;background:#f9f9f9;">
                </div>
            </div>

            {{-- Tên sách + Mã bản sao --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                <div>
                    <label style="font-size:13px;font-weight:600;color:#666;display:block;margin-bottom:6px;">TÊN SÁCH</label>
                    <input type="text"
                           value="{{ $detail->Title ?? 'N/A' }}"
                           disabled
                           style="width:100%;padding:12px;border:1.5px solid #eee;border-radius:10px;background:#f9f9f9;">
                </div>
                <div>
                    <label style="font-size:13px;font-weight:600;color:#666;display:block;margin-bottom:6px;">MÃ BẢN SAO</label>
                    <input type="text"
                           value="{{ $detail->CopyCode ?? 'N/A' }}"
                           disabled
                           style="width:100%;padding:12px;border:1.5px solid #eee;border-radius:10px;background:#f9f9f9;color:#1a7abf;font-weight:600;">
                </div>
            </div>

            {{-- Mã mượn + Ngày mượn --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                <div>
                    <label style="font-size:13px;font-weight:600;color:#666;display:block;margin-bottom:6px;">MÃ PHIẾU</label>
                    <input type="text"
                           value="#{{ $borrowing->borrowingsID }}"
                           disabled
                           style="width:100%;padding:12px;border:1.5px solid #eee;border-radius:10px;background:#f9f9f9;">
                </div>
                <div>
                    <label style="font-size:13px;font-weight:600;color:#666;display:block;margin-bottom:6px;">NGÀY MƯỢN</label>
                    <input type="text"
                           value="{{ $borrowing->borrowDate }}"
                           disabled
                           style="width:100%;padding:12px;border:1.5px solid #eee;border-radius:10px;background:#f9f9f9;">
                </div>
            </div>

            {{-- Hạn trả + Trạng thái --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
                <div>
                    <label style="font-size:13px;font-weight:600;color:#666;display:block;margin-bottom:6px;">HẠN TRẢ</label>
                    <input type="date"
                           name="DueDate"
                           value="{{ $borrowing->DueDate }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;">
                </div>
                <div>
                    <label style="font-size:13px;font-weight:600;color:#666;display:block;margin-bottom:6px;">TRẠNG THÁI</label>
                    <select name="status"
                            style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;">
                        <option value="Chờ duyệt" {{ $borrowing->Status == 'Chờ duyệt' ? 'selected' : '' }}>⏳ Chờ duyệt</option>
                        <option value="Đang mượn" {{ $borrowing->Status == 'Đang mượn' ? 'selected' : '' }}>📖 Đang mượn</option>
                        <option value="Đã trả"    {{ $borrowing->Status == 'Đã trả'    ? 'selected' : '' }}>✅ Đã trả</option>
                        <option value="Từ chối"   {{ $borrowing->Status == 'Từ chối'   ? 'selected' : '' }}>❌ Từ chối</option>
                    </select>
                </div>
            </div>

            {{-- Tình trạng sách sau khi trả --}}
            <div style="margin-bottom:28px;">
                <label style="font-size:13px;font-weight:600;color:#666;display:block;margin-bottom:6px;">TÌNH TRẠNG SÁCH SAU KHI TRẢ</label>
                <select name="BookConditionAfter"
                        style="width:48%;padding:12px;border:1.5px solid #ddd;border-radius:10px;">
                    <option value="">-- Chưa trả --</option>
                    <option value="Tốt"      {{ ($detail->BookConditionAfter ?? '') == 'Tốt'      ? 'selected' : '' }}>Tốt</option>
                    <option value="Khá"      {{ ($detail->BookConditionAfter ?? '') == 'Khá'      ? 'selected' : '' }}>Khá</option>
                    <option value="Trung bình" {{ ($detail->BookConditionAfter ?? '') == 'Trung bình' ? 'selected' : '' }}>Trung bình</option>
                    <option value="Hư hỏng"  {{ ($detail->BookConditionAfter ?? '') == 'Hư hỏng'  ? 'selected' : '' }}>Hư hỏng</option>
                </select>
            </div>

            <div style="display:flex;gap:12px;padding-top:20px;border-top:1px solid #eee;">
                <a href="{{ route('librarian.borrowings.index') }}"
                   style="background:#6c757d;color:#fff;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:700;">
                    Quay về
                </a>
                <button type="submit"
                        style="background:#1a7abf;color:#fff;padding:12px 28px;border:none;border-radius:8px;font-weight:700;cursor:pointer;">
                    💾 Lưu thay đổi
                </button>
            </div>
        </form>
    </div>

@endsection
