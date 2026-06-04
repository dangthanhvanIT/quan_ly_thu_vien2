@extends('admin.layouts.main')
@section('content')
    <h1 style="font-size:26px;font-weight:800;margin-bottom:20px;">DANH SÁCH SÁCH</h1>

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:12px 16px;border-radius:8px;margin-bottom:16px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.books.create') }}"
       style="background:#d4e157;color:#555;padding:10px 20px;border-radius:8px;
          text-decoration:none;font-weight:700;display:inline-block;margin-bottom:20px;">
        Thêm mới
    </a>

    <table style="width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden;">
        <thead>
        <tr style="background:#f8f9fa;">
            <th style="padding:12px;text-align:left;font-size:13px;color:#666;">MÃ SÁCH</th>
            <th style="padding:12px;text-align:left;font-size:13px;color:#666;">TÊN SÁCH</th>
            <th style="padding:12px;text-align:center;font-size:13px;color:#666;">TÁC GIẢ</th>
            <th style="padding:12px;text-align:center;font-size:13px;color:#666;">ẢNH</th>
            <th style="padding:12px;text-align:center;font-size:13px;color:#666;">THỂ LOẠI</th>
            <th style="padding:12px;text-align:center;font-size:13px;color:#666;">NXB</th>
            <th style="padding:12px;text-align:center;font-size:13px;color:#666;">SỐ LƯỢNG</th>
            <th style="padding:12px;text-align:center;font-size:13px;color:#666;">CHỨC NĂNG</th>
        </tr>
        </thead>
        <tbody>
        @foreach($books as $book)
            <tr style="border-top:1px solid #eee;">
                <td style="padding:12px;">{{ $book->Book_ID }}</td>
                <td style="padding:12px;">{{ $book->Title }}</td>
                <td style="padding:12px;text-align:center;">{{ $book->Author }}</td>
                <td style="padding:12px;text-align:center;">
                    @if($book->image)
                        <img src="{{ asset('storage/'.$book->image) }}"
                             style="width:50px;height:60px;object-fit:cover;border-radius:4px;">
                    @else
                        <span style="color:#999;">Chưa có</span>
                    @endif
                </td>
                <td style="padding:12px;text-align:center;">{{ $book->CatName }}</td>
                <td style="padding:12px;text-align:center;">{{ $book->PublisherName }}</td>
                <td style="padding:12px;text-align:center;">Tổng {{ $book->QuantityTotal }} cuốn</td>
                <td style="padding:12px;text-align:center;">
                    <a href="{{ route('admin.books.copies', $book->Book_ID) }}"
                       style="background:#10b981;color:#fff;padding:6px 12px;border-radius:6px;text-decoration:none;margin-right:4px;">
                        👁️ Chi tiết
                    </a>
                    <a href="{{ route('admin.books.edit', $book->Book_ID) }}"
                       style="background:#1a7abf;color:#fff;padding:6px 12px;border-radius:6px;text-decoration:none;margin-right:4px;">
                        ✏️ Sửa
                    </a>
                    <form method="POST" action="{{ route('admin.books.destroy', $book->Book_ID) }}"
                          style="display:inline;" onsubmit="return confirm('Bạn có chắc chắn xóa không?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                style="background:#e74c3c;color:#fff;padding:6px 12px;border-radius:6px;border:none;cursor:pointer;">
                            🗑️ Xóa
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div style="margin-top:16px;">{{ $books->links() }}</div>
@endsection
