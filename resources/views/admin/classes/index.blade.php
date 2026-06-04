@extends('admin.layouts.main')

@section('content')
    <h1 style="font-size:26px;font-weight:800;margin-bottom:20px;">DANH SÁCH LỚP</h1>

    @if(session('error'))
        <div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:8px; margin-bottom:20px;">
            ❌ {{ session('error') }}
        </div>
    @endif

    <a href="{{ route('admin.classes.create') }}"
       style="background:#d4e157; color:#555; padding:10px 20px; border-radius:8px; text-decoration:none; font-weight:700; display:inline-block; margin-bottom:20px;">
        Thêm mới
    </a>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden;">
            <thead>
            <tr style="background:#f8f9fa; height:55px;">
                <th style="padding:10px 14px; text-align:center;">MÃ LỚP</th>
                <th style="padding:10px 14px; text-align:center;">TÊN LỚP</th>
                <th style="padding:10px 14px; text-align:center;">KHÓA</th>
                <th style="padding:10px 14px; text-align:center;">NGÀNH</th>
                <th style="padding:10px 14px; text-align:center;">NĂM HỌC</th>
                <th style="padding:10px 14px; text-align:center;">CHỨC NĂNG</th>
            </tr>
            </thead>
            <tbody>
            @foreach($classes as $class)
                <tr style="border-top:1px solid #eee; height:60px;">
                    <td style="padding:10px 14px; text-align:center;">{{ $class->classID }}</td>
                    <td style="padding:10px 14px; text-align:center;">{{ $class->className }}</td>
                    <td style="padding:10px 14px; text-align:center;">{{ $class->Course }}</td>
                    <td style="padding:10px 14px; text-align:center;">{{ $class->MajorName }}</td>
                    <td style="padding:10px 14px; text-align:center;">
                        @if($class->year_start)
                            {{ $class->year_start }} - {{ $class->year_end }}
                        @else
                            <span style="color:red;">Chưa chọn</span>
                        @endif
                    </td>
                    <td style="padding:10px 14px; text-align:center;">
                        <a href="{{ route('admin.classes.edit', $class->classID) }}"
                           style="background:#1a7abf; color:#fff; padding:5px 10px; border-radius:6px; text-decoration:none; font-size:13px;">✏️</a>

                        <form method="POST" action="{{ route('admin.classes.destroy', $class->classID) }}" style="display:inline;" onsubmit="return confirm('Xóa lớp này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:#e74c3c; color:#fff; padding:5px 10px; border-radius:6px; border:none; cursor:pointer; font-size:13px;">🗑️</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">
        {{ $classes->links() }}
    </div>
@endsection
