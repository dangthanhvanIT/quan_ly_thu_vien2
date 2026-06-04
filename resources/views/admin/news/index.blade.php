@extends('admin.layouts.main')

@section('content')
    <h1 style="font-size:26px; font-weight:800; margin-bottom:20px;">DANH SÁCH TIN TỨC</h1>

    @if(session('success'))
        <div style="background:#d4edda; color:#155724; padding:12px 16px;
                border-radius:8px; margin-bottom:16px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.news.create') }}"
       style="background:#d4e157; color:#555; padding:10px 20px; border-radius:8px;
          text-decoration:none; font-weight:700; display:inline-block; margin-bottom:20px;">
        + Thêm tin tức
    </a>

    <table style="width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden;">
        <thead>
        <tr style="background:#f8f9fa;">
            <th style="padding:14px 20px; text-align:left; font-size:13px; color:#666;">STT</th>
            <th style="padding:14px 20px; text-align:left; font-size:13px; color:#666;">ẢNH</th>
            <th style="padding:14px 20px; text-align:left; font-size:13px; color:#666;">TIÊU ĐỀ</th>
            <th style="padding:14px 20px; text-align:center; font-size:13px; color:#666;">NHÃN</th>
            <th style="padding:14px 20px; text-align:center; font-size:13px; color:#666;">NGÀY ĐĂNG</th>
            <th style="padding:14px 20px; text-align:center; font-size:13px; color:#666;">CHỨC NĂNG</th>
        </tr>
        </thead>
        <tbody>
        @foreach($news as $item)
            <tr style="border-top:1px solid #eee;">
                <td style="padding:14px 20px;">{{ $loop->iteration }}</td>
                <td style="padding:14px 20px;">
                    @if($item->image)
                        <img src="{{ asset('storage/'.$item->image) }}"
                             style="width:56px; height:56px; object-fit:cover; border-radius:8px;">
                    @else
                        <span style="font-size:28px;">{{ $item->icon }}</span>
                    @endif
                </td>
                <td style="padding:14px 20px;">{{ $item->title }}</td>
                <td style="padding:14px 20px; text-align:center;">
                    <span style="background:#e3f2fd; color:#1565C0; padding:3px 10px;
                          border-radius:20px; font-size:12px; font-weight:700;">
                        {{ $item->tag }}
                    </span>
                </td>
                <td style="padding:14px 20px; text-align:center; font-size:13px; color:#666;">
                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}
                </td>
                <td style="padding:14px 20px; text-align:center;">
                    <a href="{{ route('admin.news.edit', $item->id) }}"
                       style="background:#1a7abf; color:#fff; padding:6px 14px;
                          border-radius:6px; text-decoration:none; margin-right:6px;">
                        ✏️ Sửa
                    </a>
                    <form method="POST"
                          action="{{ route('admin.news.destroy', $item->id) }}"
                          style="display:inline;"
                          onsubmit="return confirm('Bạn có chắc chắn xóa không?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                style="background:#e74c3c; color:#fff; padding:6px 14px;
                                   border-radius:6px; border:none; cursor:pointer;">
                            🗑️ Xóa
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        @if($news->isEmpty())
            <tr><td colspan="6" style="padding:30px; text-align:center; color:#999;">
                    Chưa có tin tức nào. Hãy thêm tin tức mới!
                </td></tr>
        @endif
        </tbody>
    </table>

    <div style="margin-top:16px;">{{ $news->links() }}</div>
@endsection
