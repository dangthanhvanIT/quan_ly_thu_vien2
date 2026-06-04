@extends('admin.layouts.main')
@section('content')
    <h1 style="font-size:26px;font-weight:800;margin-bottom:28px;">THÊM MỚI NHÀ XUẤT BẢN</h1>
    <div style="background:#fff;border-radius:16px;padding:32px;max-width:700px;">
        <form method="POST" action="{{ route('admin.publishers.store') }}">
            @csrf
            <div style="margin-bottom:20px;">
                <label style="font-size:16px;font-weight:600;">Tên nhà xuất bản</label>
                <input type="text" name="PublisherName" value="{{ old('PublisherName') }}"
                       placeholder="Nhập tên nhà xuất bản..."
                       style="width:100%;padding:14px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                @error('PublisherName')<small style="color:#e74c3c">{{ $message }}</small>@enderror
            </div>
            <div style="margin-bottom:20px;">
                <label style="font-size:16px;font-weight:600;">Địa chỉ</label>
                <input type="text" name="Address" value="{{ old('Address') }}"
                       placeholder="Nhập địa chỉ..."
                       style="width:100%;padding:14px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
            </div>
            <div style="margin-bottom:20px;">
                <label style="font-size:16px;font-weight:600;">Email</label>
                <input type="email" name="Email" value="{{ old('Email') }}"
                       placeholder="Nhập email..."
                       style="width:100%;padding:14px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
            </div>
            <div style="margin-bottom:20px;">
                <label style="font-size:16px;font-weight:600;">Số điện thoại</label>
                <input type="text" name="Phone" value="{{ old('Phone') }}"
                       placeholder="Nhập số điện thoại..."
                       style="width:100%;padding:14px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
            </div>
            <div style="display:flex;gap:12px;margin-top:24px;">
                <a href="{{ route('admin.publishers.index') }}"
                   style="background:#1a7abf;color:#fff;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:700;">
                    Quay về
                </a>
                <button type="submit"
                        style="background:#1a7abf;color:#fff;padding:12px 28px;border-radius:8px;border:none;cursor:pointer;font-weight:700;">
                    Lưu
                </button>
            </div>
        </form>
    </div>
@endsection
