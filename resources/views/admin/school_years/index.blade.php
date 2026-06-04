@extends('admin.layouts.main')

@section('content')
    <h1 style="font-weight:800; margin-bottom:20px;">QUẢN LÝ NĂM HỌC</h1>

    @if(session('success'))
        <div style="background:#d4edda; color:#155724; padding:15px; border-radius:8px; margin-bottom:20px;">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:8px; margin-bottom:20px;">{{ session('error') }}</div>
    @endif

    <div style="background:#fff; border-radius:12px; padding:20px; margin-bottom:20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <form action="{{ route('admin.school_years.store') }}" method="POST" style="display:flex; gap:15px; align-items:flex-end;">
            @csrf
            <div style="flex:1;">
                <label>Năm bắt đầu</label>
                <input type="number" name="year_start" required style="width:100%; padding:8px; border-radius:5px; border:1px solid #ddd;">
            </div>
            <div style="flex:1;">
                <label>Năm kết thúc</label>
                <input type="number" name="year_end" required style="width:100%; padding:8px; border-radius:5px; border:1px solid #ddd;">
            </div>
            <button type="submit" style="background:#1a7abf; color:#fff; border:none; padding:10px 20px; border-radius:6px; cursor:pointer;">THÊM MỚI</button>
        </form>
    </div>

    <table style="width:100%; background:#fff; border-collapse:collapse; border-radius:12px; overflow:hidden;">
        <thead>
        <tr style="background:#f8f9fa; border-bottom:2px solid #eee;">
            <th style="padding:15px;">ID</th>
            <th style="padding:15px;">Năm học</th>
            <th style="padding:15px;">Hành động</th>
        </tr>
        </thead>
        <tbody>
        @foreach($schoolYears as $year)
            <tr style="border-bottom:1px solid #eee; text-align:center;">
                <td style="padding:15px;">{{ $year->School_year_id }}</td>
                <td style="padding:15px; font-weight:600;">{{ $year->year_start }} - {{ $year->year_end }}</td>
                <td style="padding:15px; display:flex; justify-content:center; gap:10px;">
                    <a href="{{ route('admin.school_years.edit', $year->School_year_id) }}" style="background:#f39c12; color:#fff; padding:5px 12px; border-radius:4px; text-decoration:none; font-size:13px;">Sửa</a>

                    <form action="{{ route('admin.school_years.destroy', $year->School_year_id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?')">
                        @csrf @method('DELETE')
                        <button type="submit" style="background:#e74c3c; color:#fff; border:none; padding:5px 12px; border-radius:4px; cursor:pointer; font-size:13px;">Xóa</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
