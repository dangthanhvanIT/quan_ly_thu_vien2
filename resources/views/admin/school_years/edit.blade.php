@extends('admin.layouts.main')

@section('content')
    <h1 style="font-weight:800; margin-bottom:20px;">CHỈNH SỬA NĂM HỌC</h1>
    <div style="background:#fff; border-radius:12px; padding:25px; max-width:500px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <form action="{{ route('admin.school_years.update', $year->School_year_id) }}" method="POST">
            @csrf @method('PUT')
            <div style="margin-bottom:15px;">
                <label>Năm bắt đầu</label>
                <input type="number" name="year_start" value="{{ $year->year_start }}" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
            </div>
            <div style="margin-bottom:20px;">
                <label>Năm kết thúc</label>
                <input type="number" name="year_end" value="{{ $year->year_end }}" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;">
            </div>
            <button type="submit" style="background:#1a7abf; color:#fff; border:none; padding:10px 25px; border-radius:8px; cursor:pointer; font-weight:700;">CẬP NHẬT</button>
            <a href="{{ route('admin.school_years.index') }}" style="color:#666; margin-left:15px; text-decoration:none;">Hủy</a>
        </form>
    </div>
@endsection
