@extends('admin.layouts.main')
@section('content')

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
        <a href="{{ route('admin.readers.index') }}"
           style="background:#eee;color:#444;padding:8px 14px;border-radius:8px;text-decoration:none;font-size:13px;">
            ← Quay lại
        </a>
        <h1 style="font-size:24px;font-weight:800;">CHI TIẾT ĐỘC GIẢ</h1>
    </div>

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:12px;border-radius:8px;margin-bottom:16px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#f8d7da;color:#721c24;padding:12px;border-radius:8px;margin-bottom:16px;">
            {{ session('error') }}
        </div>
    @endif

    @php
        $rStatus = $reader->Status ?? 'Hoạt động';
    @endphp

    {{-- THÔNG TIN ĐỘC GIẢ --}}
    <div style="background:#fff;border-radius:12px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,.06);margin-bottom:24px;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;">
            <h3 style="font-size:16px;font-weight:800;color:#1a7abf;">👤 Thông tin cá nhân</h3>

            <div style="display:flex;gap:8px;">
                {{-- Nút Khóa / Kích hoạt --}}
                <form method="POST" action="{{ route('admin.readers.toggle', $reader->ReadID) }}"
                      onsubmit="return confirm('{{ $rStatus === 'Hoạt động' ? 'Khóa' : 'Kích hoạt' }} tài khoản này?')">
                    @csrf
                    <button type="submit"
                            style="background:{{ $rStatus === 'Hoạt động' ? '#e74c3c' : '#27ae60' }};color:#fff;padding:8px 16px;border-radius:8px;border:none;cursor:pointer;font-size:13px;font-weight:700;">
                        {{ $rStatus === 'Hoạt động' ? '🔒 Khóa tài khoản' : '✅ Kích hoạt' }}
                    </button>
                </form>

                {{-- Nút Sửa --}}
                <a href="{{ route('admin.readers.edit', $reader->ReadID) }}"
                   style="background:#f0ad4e;color:#fff;padding:8px 16px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;">
                    ✏️ Sửa
                </a>

                {{-- Nút Xóa --}}
                <form method="POST" action="{{ route('admin.readers.destroy', $reader->ReadID) }}"
                      onsubmit="return confirm('Bạn có chắc muốn xóa độc giả này không?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            style="background:#e74c3c;color:#fff;padding:8px 16px;border-radius:8px;border:none;cursor:pointer;font-size:13px;font-weight:700;">
                        🗑️ Xóa
                    </button>
                </form>
            </div>
        </div>

        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">
            <div>
                <div style="font-size:11px;color:#999;font-weight:700;text-transform:uppercase;margin-bottom:4px;">Họ và tên</div>
                <div style="font-size:15px;font-weight:700;">{{ $reader->FullName }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#999;font-weight:700;text-transform:uppercase;margin-bottom:4px;">Mã độc giả</div>
                <div style="font-size:14px;">{{ $reader->ReadID }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#999;font-weight:700;text-transform:uppercase;margin-bottom:4px;">Lớp</div>
                <div style="font-size:14px;">{{ $reader->className ?? '—' }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#999;font-weight:700;text-transform:uppercase;margin-bottom:4px;">Email</div>
                <div style="font-size:14px;">{{ $reader->Email ?? '—' }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#999;font-weight:700;text-transform:uppercase;margin-bottom:4px;">Số điện thoại</div>
                <div style="font-size:14px;">{{ $reader->Phone ?? '—' }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#999;font-weight:700;text-transform:uppercase;margin-bottom:4px;">Trạng thái</div>
                @if($rStatus === 'Hoạt động')
                    <span style="background:#d4edda;color:#155724;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">Hoạt động</span>
                @else
                    <span style="background:#fdecea;color:#e74c3c;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">Khóa</span>
                @endif
            </div>
            <div>
                <div style="font-size:11px;color:#999;font-weight:700;text-transform:uppercase;margin-bottom:4px;">Ngành</div>
                <div style="font-size:14px;">{{ $reader->MajorName ?? '—' }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#999;font-weight:700;text-transform:uppercase;margin-bottom:4px;">Ngày sinh</div>
                <div style="font-size:14px;">{{ $reader->DateOfBirth ?? '—' }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#999;font-weight:700;text-transform:uppercase;margin-bottom:4px;">Giới tính</div>
                <div style="font-size:14px;">{{ $reader->gender ?? '—' }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#999;font-weight:700;text-transform:uppercase;margin-bottom:4px;">Địa chỉ</div>
                <div style="font-size:14px;">{{ $reader->Address ?? '—' }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#999;font-weight:700;text-transform:uppercase;margin-bottom:4px;">Quê quán</div>
                <div style="font-size:14px;">{{ $reader->hometown ?? '—' }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:#999;font-weight:700;text-transform:uppercase;margin-bottom:4px;">Chức vụ</div>
                <div style="font-size:14px;">{{ $reader->Status ?? '—' }}</div>
            </div>
        </div>
    </div>

    {{-- LỊCH SỬ MƯỢN --}}
    <div style="background:#fff;border-radius:12px;padding:24px;box-shadow:0 2px 12px rgba(0,0,0,.06);">
        <h3 style="font-size:16px;font-weight:800;color:#1a7abf;margin-bottom:16px;">📋 Lịch sử mượn sách</h3>

        @if($borrowings->isEmpty())
            <p style="color:#999;text-align:center;padding:16px 0;">Chưa có lịch sử mượn sách.</p>
        @else
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                <tr style="background:#f8f9fa;">
                    <th style="padding:10px 12px;font-size:12px;color:#666;text-align:center;">MÃ PHIẾU</th>
                    <th style="padding:10px 12px;font-size:12px;color:#666;">TÊN SÁCH</th>
                    <th style="padding:10px 12px;font-size:12px;color:#666;text-align:center;">MÃ BẢN SAO</th>
                    <th style="padding:10px 12px;font-size:12px;color:#666;text-align:center;">NGÀY MƯỢN</th>
                    <th style="padding:10px 12px;font-size:12px;color:#666;text-align:center;">HẠN TRẢ</th>
                    <th style="padding:10px 12px;font-size:12px;color:#666;text-align:center;">TRẠNG THÁI</th>
                    <th style="padding:10px 12px;font-size:12px;color:#666;text-align:center;">PHẠT</th>
                </tr>
                </thead>
                <tbody>
                @foreach($borrowings as $b)
                    @php
                        $bFine = $b->fine ?? 0;
                        $bStatus = $b->Status ?? '—';
                    @endphp
                    <tr style="border-top:1px solid #eee;">
                        <td style="padding:10px 12px;text-align:center;font-weight:600;">#{{ $b->borrowingsID }}</td>
                        <td style="padding:10px 12px;">{{ $b->Title ?? '—' }}</td>
                        <td style="padding:10px 12px;text-align:center;">{{ $b->CopyCode ?? '—' }}</td>
                        <td style="padding:10px 12px;text-align:center;">{{ $b->borrowDate ?? '—' }}</td>
                        <td style="padding:10px 12px;text-align:center;">{{ $b->DueDate ?? '—' }}</td>
                        <td style="padding:10px 12px;text-align:center;">
                            @if($bStatus == 'Đang mượn')
                                <span style="background:#cce5ff;color:#004085;padding:3px 8px;border-radius:20px;font-size:11px;font-weight:600;">Đang mượn</span>
                            @elseif($bStatus == 'Đã trả')
                                <span style="background:#d4edda;color:#155724;padding:3px 8px;border-radius:20px;font-size:11px;font-weight:600;">Đã trả</span>
                            @elseif($bStatus == 'Chờ duyệt')
                                <span style="background:#fff3cd;color:#856404;padding:3px 8px;border-radius:20px;font-size:11px;font-weight:600;">Chờ duyệt</span>
                            @else
                                <span style="background:#fdecea;color:#e74c3c;padding:3px 8px;border-radius:20px;font-size:11px;font-weight:600;">{{ $bStatus }}</span>
                            @endif
                        </td>
                        <td style="padding:10px 12px;text-align:center;color:{{ $bFine > 0 ? '#e74c3c' : '#999' }};font-weight:{{ $bFine > 0 ? '700' : '400' }};">
                            {{ $bFine > 0 ? number_format($bFine) . ' đ' : '—' }}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

@endsection
