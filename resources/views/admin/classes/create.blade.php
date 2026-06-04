@extends('admin.layouts.main')

@section('content')
    <h1 style="font-size:26px;font-weight:800;margin-bottom:28px;">THÊM MỚI LỚP</h1>

    <div style="background:#fff; border-radius:16px; padding:32px; max-width:700px;">
        <form method="POST" action="{{ route('admin.classes.store') }}">
            @csrf
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
                <div>
                    <label style="font-size:15px; font-weight:600;">Tên lớp</label>
                    <input type="text" name="className" placeholder="Nhập tên lớp..." required style="width:100%; padding:12px; border:1.5px solid #ddd; border-radius:10px; margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px; font-weight:600;">Khóa</label>
                    <input type="text" name="Course" placeholder="VD: K17" required style="width:100%; padding:12px; border:1.5px solid #ddd; border-radius:10px; margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px; font-weight:600;">Ngành</label>
                    <select name="MajorID" required style="width:100%; padding:12px; border:1.5px solid #ddd; border-radius:10px; margin-top:8px;">
                        <option value="">-- Chọn ngành --</option>
                        @foreach($majors as $major)
                            <option value="{{ $major->MajorID }}">{{ $major->MajorName }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:15px; font-weight:600;">Năm học</label>
                    <select name="School_year_id" required style="width:100%; padding:12px; border:1.5px solid #ddd; border-radius:10px; margin-top:8px;">
                        <option value="">-- Chọn năm học --</option>
                        @foreach($schoolYears as $year)
                            <option value="{{ $year->School_year_id }}">{{ $year->year_start }} - {{ $year->year_end }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display:flex; gap:12px; margin-top:28px;">
                <a href="{{ route('admin.classes.index') }}" style="background:#6c757d; color:#fff; padding:12px 28px; border-radius:8px; text-decoration:none; font-weight:700;">Quay về</a>
                <button type="submit" style="background:#1a7abf; color:#fff; padding:12px 28px; border-radius:8px; border:none; cursor:pointer; font-weight:700;">Lưu</button>
            </div>
        </form>
    </div>
@endsection
