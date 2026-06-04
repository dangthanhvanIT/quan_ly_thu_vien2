@extends('librarian.layouts.main')
@section('content')

    {{-- Tiêu đề trang và nút Thêm mới giống thiết kế Admin --}}
    <div style="margin-bottom: 24px;">
        <h1 style="font-size: 24px; font-weight: 800; color: #111; text-transform: uppercase; margin: 0 0 16px 0;">DANH SÁCH SÁCH</h1>
        <a href="#" style="background: #b8c934; color: #fff; padding: 10px 20px; border-radius: 6px; font-weight: 700; text-decoration: none; display: inline-block; font-size: 14px; box-shadow: 0 2px 6px rgba(184,201,52,0.3);">
            Thêm mới
        </a>
    </div>

    {{-- Khung tìm kiếm và bộ lọc phân loại --}}
    <div style="background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 2px 12px rgba(0,0,0,.04); margin-bottom: 20px;">
        <form method="GET" action="{{ route('librarian.books.index') }}" style="display: flex; gap: 12px; align-items: center;">
            <div style="flex: 1;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm theo tên sách, tác giả..."
                       style="width: 100%; padding: 11px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; outline: none;">
            </div>
            <div style="width: 220px;">
                <select name="category" style="width: 100%; padding: 11px 16px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; outline: none; background: #fff;">
                    <option value="">— Tất cả thể loại —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->catID }}" {{ request('category') == $cat->catID ? 'selected' : '' }}>
                            {{ $cat->CatName }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" style="background: #1a7abf; color: #fff; border: none; padding: 11px 24px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 14px;">
                Tìm kiếm
            </button>
        </form>
    </div>

    {{-- Bảng cấu trúc 100% cột như Admin --}}
    <div style="background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 12px rgba(0,0,0,.04);">
        @if($books->isEmpty())
            <p style="text-align: center; color: #999; padding: 40px 0; margin: 0;">Không tìm thấy cuốn sách nào trong hệ thống.</p>
        @else
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #edf2f7;">
                    <th style="padding: 14px 12px; font-size: 12px; color: #4a5568; font-weight: 700; width: 80px; text-align: center;">MÃ SÁCH</th>
                    <th style="padding: 14px 12px; font-size: 12px; color: #4a5568; font-weight: 700;">TÊN SÁCH</th>
                    <th style="padding: 14px 12px; font-size: 12px; color: #4a5568; font-weight: 700;">TÁC GIẢ</th>
                    <th style="padding: 14px 12px; font-size: 12px; color: #4a5568; font-weight: 700; width: 90px; text-align: center;">ẢNH</th>
                    <th style="padding: 14px 12px; font-size: 12px; color: #4a5568; font-weight: 700;">THỂ LOẠI</th>
                    <th style="padding: 14px 12px; font-size: 12px; color: #4a5568; font-weight: 700;">NXB</th>
                    <th style="padding: 14px 12px; font-size: 12px; color: #4a5568; font-weight: 700; width: 130px; text-align: center;">SỐ LƯỢNG</th>
                    <th style="padding: 14px 12px; font-size: 12px; color: #4a5568; font-weight: 700; width: 200px; text-align: center;">CHỨC NĂNG</th>
                </tr>
                </thead>
                <tbody>
                @foreach($books as $item)
                    <tr style="border-bottom: 1px solid #edf2f7; transition: background 0.2s;" onmouseover="this.style.backgroundColor='#f7fafc'" onmouseout="this.style.backgroundColor='transparent'">
                        <td style="padding: 14px 12px; text-align: center; font-weight: 600; color: #4a5568;">{{ $item->Book_ID }}</td>
                        <td style="padding: 14px 12px; font-weight: 700; color: #1a202c; max-width: 240px;">{{ $item->Title }}</td>
                        <td style="padding: 14px 12px; color: #4a5568;">{{ $item->Author }}</td>
                        <td style="padding: 14px 12px; text-align: center;">
                            @if(!empty($item->image))
                                <img src="{{ asset('storage/' . $item->image) }}" alt="Bìa" style="width: 45px; height: 60px; object-fit: cover; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.08);">
                            @else
                                <span style="font-size: 11px; color: #cbd5e0; font-weight: 600;">—</span>
                            @endif
                        </td>
                        <td style="padding: 14px 12px; color: #4a5568;">
                            <span style="background: #edf2f7; padding: 4px 10px; border-radius: 6px; font-size: 13px;">{{ $item->cat_name }}</span>
                        </td>
                        <td style="padding: 14px 12px; color: #4a5568;">{{ $item->pub_name }}</td>
                        <td style="padding: 14px 12px; text-align: center; font-weight: 700; color: #2d3748;">
                            Tổng {{ $item->QuantityTotal ?? $item->Quantity ?? 0 }} cuốn
                        </td>
                        <td style="padding: 14px 12px; text-align: center;">
                            <div style="display: flex; gap: 6px; justify-content: center;">
                                {{-- Nút Chi tiết (Xanh lá giống Admin) --}}
                                <a href="{{ route('librarian.books.show', $item->Book_ID) }}"
                                   style="background: #00a65a; color: #fff; padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                    Chi tiết
                                </a>

                                {{-- Nút Sửa (Xanh lam giống Admin) --}}
                                <a href="{{ route('librarian.books.edit', $item->Book_ID) }}"
                                   style="background: #007bff; color: #fff; padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                    Sửa
                                </a>

                                {{-- Nút Xóa (Đỏ giống Admin) --}}
                                <button type="button" onclick="alert('Tính năng xóa đầu sách thuộc thẩm quyền của bộ phận Quản trị hệ thống!')"
                                        style="background: #dd4b39; color: #fff; border: none; padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                                    Xóa
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            {{-- Phân trang chuẩn Laravel --}}
            <div style="margin-top: 20px; display: flex; justify-content: flex-end;">
                {{ $books->links() }}
            </div>
        @endif
    </div>

@endsection
