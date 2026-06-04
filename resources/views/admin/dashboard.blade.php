@extends('admin.layouts.main')
@section('content')
    <h1 style="font-size:28px;font-weight:800;margin-bottom:28px;">MÀN HÌNH QUẢN TRỊ</h1>

    {{-- 4 CARD TỔNG QUAN --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

        <div style="background:#fff;border-radius:16px;padding:28px;">
            <p style="color:#1a7abf;font-weight:700;font-size:13px;">TỔNG SỐ SÁCH ĐANG CÓ TRONG HỆ THỐNG</p>
            <p style="font-size:42px;font-weight:800;margin:12px 0;">{{ $totalBooks }}</p>
            <a href="{{ route('admin.books.index') }}"
               style="background:#6c3fc5;color:#fff;padding:10px 20px;border-radius:8px;
                      text-decoration:none;font-weight:700;font-size:13px;">
                LÀM MỚI DỮ LIỆU
            </a>
        </div>

        <div style="background:#fff;border-radius:16px;padding:28px;">
            <p style="color:#e91e8c;font-weight:700;font-size:13px;">TỔNG SỐ ĐỘC GIẢ CÓ TRONG HỆ THỐNG</p>
            <p style="font-size:42px;font-weight:800;margin:12px 0;">{{ $totalReaders }}</p>
            <a href="{{ route('admin.readers.index') }}"
               style="background:#f48fb1;color:#fff;padding:10px 20px;border-radius:8px;
                      text-decoration:none;font-weight:700;font-size:13px;">
                LÀM MỚI DỮ LIỆU
            </a>
        </div>

        <div style="background:#fff;border-radius:16px;padding:28px;">
            <p style="color:#f59e0b;font-weight:700;font-size:13px;">TỔNG SỐ ĐỘC GIẢ ĐANG MƯỢN SÁCH</p>
            <p style="font-size:42px;font-weight:800;margin:12px 0;">{{ $totalBorrowing }}</p>
            <a href="{{ route('admin.borrowings.index') }}"
               style="background:#d4e157;color:#555;padding:10px 20px;border-radius:8px;
                      text-decoration:none;font-weight:700;font-size:13px;">
                LÀM MỚI DỮ LIỆU
            </a>
        </div>

        <div style="background:#fff;border-radius:16px;padding:28px;">
            <p style="color:#10b981;font-weight:700;font-size:13px;">TỔNG SỐ THỦ THƯ CÓ TRONG HỆ THỐNG</p>
            <p style="font-size:42px;font-weight:800;margin:12px 0;">{{ $totalLibrarians }}</p>
            <a href="{{ route('admin.librarians.index') }}"
               style="background:#6ee7b7;color:#555;padding:10px 20px;border-radius:8px;
                      text-decoration:none;font-weight:700;font-size:13px;">
                LÀM MỚI DỮ LIỆU
            </a>
        </div>

    </div>

    {{-- THỐNG KÊ --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:28px;">

        {{-- Top sách mượn nhiều nhất --}}
        <div style="background:#fff;border-radius:16px;padding:24px;">
            <h3 style="font-size:14px;font-weight:800;color:#1a7abf;margin-bottom:16px;
                       padding-bottom:10px;border-bottom:2px solid #e9ecef;">
                📚 SÁCH ĐƯỢC MƯỢN NHIỀU NHẤT
            </h3>
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                <tr style="background:#f8f9fa;">
                    <th style="padding:8px;font-size:12px;color:#666;text-align:left;width:40px;">#</th>
                    <th style="padding:8px;font-size:12px;color:#666;text-align:left;">TÊN SÁCH</th>
                    <th style="padding:8px;font-size:12px;color:#666;text-align:center;width:100px;">LƯỢT MƯỢN</th>
                </tr>
                </thead>
                <tbody>
                @forelse($mostBorrowedBooks as $i => $book)
                    <tr style="border-top:1px solid #f0f0f0;">
                        <td style="padding:10px 8px;">
                            @if($i == 0)
                                <span style="background:#f59e0b;color:#fff;width:24px;height:24px;
                                                 border-radius:50%;display:inline-flex;align-items:center;
                                                 justify-content:center;font-size:12px;font-weight:800;">1</span>
                            @elseif($i == 1)
                                <span style="background:#94a3b8;color:#fff;width:24px;height:24px;
                                                 border-radius:50%;display:inline-flex;align-items:center;
                                                 justify-content:center;font-size:12px;font-weight:800;">2</span>
                            @elseif($i == 2)
                                <span style="background:#cd7c2f;color:#fff;width:24px;height:24px;
                                                 border-radius:50%;display:inline-flex;align-items:center;
                                                 justify-content:center;font-size:12px;font-weight:800;">3</span>
                            @else
                                <span style="color:#999;font-size:13px;font-weight:600;
                                                 padding-left:6px;">{{ $i + 1 }}</span>
                            @endif
                        </td>
                        <td style="padding:10px 8px;font-size:13px;font-weight:600;
                                       overflow:hidden;text-overflow:ellipsis;white-space:nowrap;
                                       max-width:180px;" title="{{ $book->Title }}">
                            {{ $book->Title }}
                        </td>
                        <td style="padding:10px 8px;text-align:center;">
                                <span style="background:#dbeafe;color:#1a7abf;padding:4px 12px;
                                             border-radius:20px;font-size:12px;font-weight:700;">
                                    {{ $book->borrow_count }} lượt
                                </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="padding:24px;text-align:center;color:#999;font-size:13px;">
                            Chưa có dữ liệu mượn sách
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Top sinh viên mượn nhiều nhất --}}
        <div style="background:#fff;border-radius:16px;padding:24px;">
            <h3 style="font-size:14px;font-weight:800;color:#10b981;margin-bottom:16px;
                       padding-bottom:10px;border-bottom:2px solid #e9ecef;">
                🎓 SINH VIÊN MƯỢN SÁCH NHIỀU NHẤT
            </h3>
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                <tr style="background:#f8f9fa;">
                    <th style="padding:8px;font-size:12px;color:#666;text-align:left;width:40px;">#</th>
                    <th style="padding:8px;font-size:12px;color:#666;text-align:left;">HỌ TÊN</th>
                    <th style="padding:8px;font-size:12px;color:#666;text-align:left;">SĐT</th>
                    <th style="padding:8px;font-size:12px;color:#666;text-align:center;width:100px;">LƯỢT MƯỢN</th>
                </tr>
                </thead>
                <tbody>
                @forelse($mostActiveReaders as $i => $reader)
                    <tr style="border-top:1px solid #f0f0f0;">
                        <td style="padding:10px 8px;">
                            @if($i == 0)
                                <span style="background:#f59e0b;color:#fff;width:24px;height:24px;
                                                 border-radius:50%;display:inline-flex;align-items:center;
                                                 justify-content:center;font-size:12px;font-weight:800;">1</span>
                            @elseif($i == 1)
                                <span style="background:#94a3b8;color:#fff;width:24px;height:24px;
                                                 border-radius:50%;display:inline-flex;align-items:center;
                                                 justify-content:center;font-size:12px;font-weight:800;">2</span>
                            @elseif($i == 2)
                                <span style="background:#cd7c2f;color:#fff;width:24px;height:24px;
                                                 border-radius:50%;display:inline-flex;align-items:center;
                                                 justify-content:center;font-size:12px;font-weight:800;">3</span>
                            @else
                                <span style="color:#999;font-size:13px;font-weight:600;
                                                 padding-left:6px;">{{ $i + 1 }}</span>
                            @endif
                        </td>
                        <td style="padding:10px 8px;font-size:13px;font-weight:600;">
                            {{ $reader->FullName }}
                        </td>
                        <td style="padding:10px 8px;font-size:12px;color:#666;">
                            {{ $reader->Phone ?? 'N/A' }}
                        </td>
                        <td style="padding:10px 8px;text-align:center;">
                                <span style="background:#d1fae5;color:#10b981;padding:4px 12px;
                                             border-radius:20px;font-size:12px;font-weight:700;">
                                    {{ $reader->borrow_count }} lượt
                                </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding:24px;text-align:center;color:#999;font-size:13px;">
                            Chưa có dữ liệu
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection
