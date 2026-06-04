@extends('admin.layouts.main')
@section('content')
    <h1 style="font-size:26px;font-weight:800;margin-bottom:20px;">DANH SÁCH MƯỢN SÁCH</h1>

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:12px 16px;border-radius:8px;margin-bottom:16px;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div style="background:#f8d7da;color:#721c24;padding:12px 16px;border-radius:8px;margin-bottom:16px;">⚠️ {{ session('error') }}</div>
    @endif

    <a href="{{ route('admin.borrowings.create') }}"
       style="background:#d4e157;color:#555;padding:10px 20px;border-radius:8px;
              text-decoration:none;font-weight:700;display:inline-block;margin-bottom:20px;">
        Thêm mới
    </a>

    <div style="overflow-x:auto;width:100%;">
        <table style="width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden;table-layout:fixed;">
            <colgroup>
                <col style="width:5%">
                <col style="width:18%">
                <col style="width:11%">
                <col style="width:16%">
                <col style="width:10%">
                <col style="width:10%">
                <col style="width:12%">
                <col style="width:18%">
            </colgroup>
            <thead>
            <tr style="background:#f8f9fa;">
                <th style="padding:10px 8px;font-size:12px;color:#666;text-align:left;">MÃ</th>
                <th style="padding:10px 8px;font-size:12px;color:#666;text-align:left;">ĐỘC GIẢ</th>
                <th style="padding:10px 8px;font-size:12px;color:#666;text-align:left;">THỦ THƯ</th>
                <th style="padding:10px 8px;font-size:12px;color:#666;text-align:left;">SÁCH</th>
                <th style="padding:10px 8px;font-size:12px;color:#666;text-align:left;">NGÀY MƯỢN</th>
                <th style="padding:10px 8px;font-size:12px;color:#666;text-align:left;">HẠN TRẢ</th>
                <th style="padding:10px 8px;font-size:12px;color:#666;text-align:center;">TÌNH TRẠNG</th>
                <th style="padding:10px 8px;font-size:12px;color:#666;text-align:center;">CHỨC NĂNG</th>
            </tr>
            </thead>
            <tbody>
            @foreach($borrowings as $borrow)
                <tr style="border-top:1px solid #eee;">

                    {{-- MÃ --}}
                    <td style="padding:10px 8px;font-size:13px;font-weight:600;">
                        {{ $borrow->borrowingsID }}
                    </td>

                    {{-- ĐỘC GIẢ --}}
                    <td style="padding:10px 8px;">
                        <div style="font-size:13px;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            {{ $borrow->ReaderName }}
                        </div>
                        <div style="font-size:11px;color:#888;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            {{ $borrow->ReaderPhone }}
                        </div>
                    </td>

                    {{-- THỦ THƯ --}}
                    <td style="padding:10px 8px;">
                        <div style="font-size:13px;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            {{ $borrow->LibrarianName ?? 'Chưa có' }}
                        </div>
                    </td>

                    {{-- SÁCH --}}
                    <td style="padding:10px 8px;">
                        <div style="font-size:13px;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"
                             title="{{ $borrow->BookTitle }}">
                            {{ $borrow->BookTitle ?? 'N/A' }}
                        </div>
                        <div style="font-size:11px;color:#888;">ID: {{ $borrow->Book_ID ?? 'N/A' }}</div>
                        <div style="font-size:11px;color:#1a7abf;font-weight:600;">{{ $borrow->CopyCode ?? 'N/A' }}</div>
                    </td>

                    {{-- NGÀY MƯỢN --}}
                    <td style="padding:10px 8px;font-size:13px;">
                        {{ $borrow->borrowDate ? \Carbon\Carbon::parse($borrow->borrowDate)->format('d/m/Y') : 'N/A' }}
                    </td>

                    {{-- HẠN TRẢ --}}
                    <td style="padding:10px 8px;font-size:13px;">
                        {{ $borrow->DueDate ? \Carbon\Carbon::parse($borrow->DueDate)->format('d/m/Y') : 'N/A' }}
                    </td>

                    {{-- TÌNH TRẠNG --}}
                    <td style="padding:10px 8px;text-align:center;">
                        @if($borrow->Status == 'Chờ duyệt')
                            <span style="background:#fff3cd;color:#856404;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">⏳ Chờ duyệt</span>
                        @elseif($borrow->Status == 'Đang mượn')
                            <span style="background:#cce5ff;color:#004085;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">📖 Đang mượn</span>
                        @elseif($borrow->Status == 'Đã trả')
                            <span style="background:#d4edda;color:#155724;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">✅ Đã trả</span>
                        @else
                            <span style="background:#fdecea;color:#e74c3c;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;">❌ Từ chối</span>
                        @endif
                    </td>

                    {{-- CHỨC NĂNG --}}
                    <td style="padding:10px 8px;text-align:center;white-space:nowrap;">

                        {{-- Xem --}}
                        <a href="{{ route('admin.borrowings.show', $borrow->borrowingsID) }}"
                           style="background:#6c757d;color:#fff;padding:4px 8px;border-radius:6px;text-decoration:none;font-size:12px;">👁️</a>

                        {{-- Sửa --}}
                        <a href="{{ route('admin.borrowings.edit', $borrow->borrowingsID) }}"
                           style="background:#1a7abf;color:#fff;padding:4px 8px;border-radius:6px;text-decoration:none;font-size:12px;">✏️</a>

                        {{-- ✅ Duyệt / Từ chối / Xác nhận trả -- dùng Status (chữ hoa) --}}
                        @if($borrow->Status == 'Chờ duyệt')
                            <form method="POST" action="{{ route('admin.borrowings.approve', $borrow->borrowingsID) }}" style="display:inline;">
                                @csrf
                                <button type="submit"
                                        style="background:#27ae60;color:#fff;padding:4px 8px;border-radius:6px;border:none;cursor:pointer;font-size:12px;">
                                    ✅ Duyệt
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.borrowings.reject', $borrow->borrowingsID) }}" style="display:inline;">
                                @csrf
                                <button type="submit"
                                        style="background:#e74c3c;color:#fff;padding:4px 8px;border-radius:6px;border:none;cursor:pointer;font-size:12px;">
                                    ❌ Từ chối
                                </button>
                            </form>
                        @elseif($borrow->Status == 'Đang mượn')
                            <form method="POST" action="{{ route('admin.borrowings.returned', $borrow->borrowingsID) }}" style="display:inline;">
                                @csrf
                                <button type="submit"
                                        style="background:#1a7abf;color:#fff;padding:4px 8px;border-radius:6px;border:none;cursor:pointer;font-size:12px;">
                                    📥 Xác nhận trả
                                </button>
                            </form>
                        @endif

                        {{-- Xóa --}}
                        <form method="POST" action="{{ route('admin.borrowings.destroy', $borrow->borrowingsID) }}"
                              style="display:inline;"
                              onsubmit="return confirm('Xóa phiếu mượn này?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    style="background:#e74c3c;color:#fff;padding:4px 8px;border-radius:6px;border:none;cursor:pointer;font-size:12px;">
                                🗑️
                            </button>
                        </form>
                    </td>

                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">{{ $borrowings->links() }}</div>
@endsection
