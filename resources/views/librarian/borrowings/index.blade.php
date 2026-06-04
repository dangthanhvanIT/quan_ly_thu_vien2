@extends('librarian.layouts.main')
@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h1 style="font-size:26px;font-weight:800;">DANH SÁCH MƯỢN SÁCH</h1>
        <a href="{{ route('librarian.borrowings.create') }}"
           style="background:#1a7abf;color:#fff;padding:10px 20px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:700;">
            ➕ Thêm phiếu mượn
        </a>

    </div>

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:12px;border-radius:8px;margin-bottom:16px;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div style="background:#fdecea;color:#e74c3c;padding:12px;border-radius:8px;margin-bottom:16px;">{{ session('error') }}</div>
    @endif

    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden;">
            <thead>
            <tr style="background:#f8f9fa;">
                <th style="padding:12px 16px;font-size:13px;color:#666;">MÃ</th>
                <th style="padding:12px 16px;font-size:13px;color:#666;">ĐỘC GIẢ</th>
                <th style="padding:12px 16px;font-size:13px;color:#666;">SÁCH</th>
                <th style="padding:12px 16px;font-size:13px;color:#666;">MÃ BẢN SAO</th>
                <th style="padding:12px 16px;font-size:13px;color:#666;">NGÀY MƯỢN</th>
                <th style="padding:12px 16px;font-size:13px;color:#666;">HẠN TRẢ</th>
                <th style="padding:12px 16px;font-size:13px;color:#666;">TRẠNG THÁI</th>
                <th style="padding:12px 16px;font-size:13px;color:#666;">CHỨC NĂNG</th>
            </tr>
            </thead>
            <tbody>
            @foreach($borrowings as $b)
                <tr style="border-top:1px solid #eee;">
                    <td style="padding:12px 16px;text-align:center;">{{ $b->borrowingsID }}</td>
                    <td style="padding:12px 16px;text-align:center;">{{ $b->ReaderName }}</td>
                    <td style="padding:12px 16px;text-align:center;">{{ $b->BookTitle }}</td>
                    <td style="padding:12px 16px;text-align:center;">{{ $b->CopyCode }}</td>
                    <td style="padding:12px 16px;text-align:center;">{{ $b->borrowDate }}</td>
                    <td style="padding:12px 16px;text-align:center;">{{ $b->DueDate }}</td>
                    <td style="padding:12px 16px;text-align:center;">
                        @if($b->Status == 'Chờ duyệt')
                            <span style="background:#fff3cd;color:#856404;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">Chờ duyệt</span>
                        @elseif($b->Status == 'Đang mượn')
                            <span style="background:#cce5ff;color:#004085;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">Đang mượn</span>
                        @elseif($b->Status == 'Đã trả')
                            <span style="background:#d4edda;color:#155724;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">Đã trả</span>
                        @elseif($b->Status == 'Từ chối')
                            <span style="background:#fdecea;color:#e74c3c;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">Từ chối</span>
                        @else
                            <span style="background:#eee;color:#999;padding:4px 10px;border-radius:20px;font-size:12px;">Chưa xác định</span>
                        @endif
                    </td>
                    <td style="padding:12px 16px;text-align:center;">
                        <a href="{{ route('librarian.borrowings.show', $b->borrowingsID) }}"
                           style="background:#6c757d;color:#fff;padding:5px 10px;border-radius:6px;text-decoration:none;font-size:12px;">👁️</a>

                        <a href="{{ route('librarian.borrowings.edit', $b->borrowingsID) }}"
                           style="background:#f39c12;color:#fff;padding:5px 10px;border-radius:6px;text-decoration:none;font-size:12px;">✏️</a>

                        @if($b->Status == 'Chờ duyệt')
                            <form method="POST" action="{{ route('librarian.borrowings.approve', $b->borrowingsID) }}" style="display:inline;">
                                @csrf
                                <button type="submit" style="background:#27ae60;color:#fff;padding:5px 10px;border-radius:6px;border:none;cursor:pointer;font-size:12px;">✅ Duyệt</button>
                            </form>
                            <form method="POST" action="{{ route('librarian.borrowings.reject', $b->borrowingsID) }}" style="display:inline;">
                                @csrf
                                <button type="submit" style="background:#e74c3c;color:#fff;padding:5px 10px;border-radius:6px;border:none;cursor:pointer;font-size:12px;">❌ Từ chối</button>
                            </form>
                        @elseif($b->Status == 'Đang mượn')
                            <form method="POST" action="{{ route('librarian.borrowings.returned', $b->borrowingsID) }}" style="display:inline;">
                                @csrf
                                <button type="submit" style="background:#1a7abf;color:#fff;padding:5px 10px;border-radius:6px;border:none;cursor:pointer;font-size:12px;">📥 Xác nhận trả</button>
                            </form>
                        @else
                            <span style="color:#999;font-size:12px;">—</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div style="margin-top:16px;">{{ $borrowings->links() }}</div>
@endsection
