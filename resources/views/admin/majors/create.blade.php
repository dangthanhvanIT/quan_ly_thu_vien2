@extends('admin.layouts.main')
@section('content')
    <h1 style="font-size:26px;font-weight:800;margin-bottom:28px;">THÊM MỚI NGÀNH</h1>
    <div style="background:#fff;border-radius:16px;padding:32px;max-width:700px;">
        <form method="POST" action="{{ route('admin.majors.store') }}">
            @csrf
            <div style="margin-bottom:20px;">
                <label style="font-size:16px;font-weight:600;">Tên ngành</label>
                <input type="text" name="MajorName" value="{{ old('MajorName') }}"
                       placeholder="Nhập tên ngành..."
                       style="width:100%;padding:14px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                @error('MajorName')<small style="color:#e74c3c">{{ $message }}</small>@enderror
            </div>
            <div style="display:flex;gap:12px;margin-top:24px;">
                <a href="{{ route('admin.majors.index') }}"
                   style="background:#1a7abf;color:#fff;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:700;">Quay về</a>
                <button type="submit"
                        style="background:#1a7abf;color:#fff;padding:12px 28px;border-radius:8px;border:none;cursor:pointer;font-weight:700;">Lưu</button>
            </div>
        </form>
    </div>
@endsection
