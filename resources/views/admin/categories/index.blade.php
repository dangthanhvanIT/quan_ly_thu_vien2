@extends('admin.layouts.main')

@section('content')
    <h1 style="font-size:26px; font-weight:800; margin-bottom:20px;">DANH SÁCH THỂ LOẠI</h1>

    @if(session('success'))
        <div style="background:#d4edda; color:#155724; padding:12px 16px;
                border-radius:8px; margin-bottom:16px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.categories.create') }}"
       style="background:#d4e157; color:#555; padding:10px 20px; border-radius:8px;
          text-decoration:none; font-weight:700; display:inline-block; margin-bottom:20px;">
        Thêm mới
    </a>

    <table style="width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden;">
        <thead>
        <tr style="background:#f8f9fa;">
            <th style="padding:14px 20px; text-align:left; font-size:13px; color:#666;">MÃ THỂ LOẠI</th>
            <th style="padding:14px 20px; text-align:center; font-size:13px; color:#666;">TÊN THỂ LOẠI</th>
            <th style="padding:14px 20px; text-align:center; font-size:13px; color:#666;">CHỨC NĂNG</th>
        </tr>
        </thead>
        <tbody>
        @foreach($categories as $cat)
            <tr style="border-top:1px solid #eee;">
                <td style="padding:14px 20px;">{{ $cat->catID }}</td>
                <td style="padding:14px 20px; text-align:center;">{{ $cat->CatName }}</td>
                <td style="padding:14px 20px; text-align:center;">
                    <a href="{{ route('admin.categories.edit', $cat->catID) }}"
                       style="background:#1a7abf; color:#fff; padding:6px 14px;
                          border-radius:6px; text-decoration:none; margin-right:6px;">
                        ✏️ Sửa
                    </a>
                    <form method="POST"
                          action="{{ route('admin.categories.destroy', $cat->catID) }}"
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
        </tbody>
    </table>

    <div style="margin-top:16px;">{{ $categories->links() }}</div>
@endsection
