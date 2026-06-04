@extends('admin.layouts.main')
@section('content')
    <h1 style="font-size:26px;font-weight:800;margin-bottom:28px;">THÊM MỚI ĐỘC GIẢ</h1>
    <div style="background:#fff;border-radius:16px;padding:32px;max-width:800px;">
        <form method="POST" action="{{ route('admin.readers.store') }}" enctype="multipart/form-data">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div>
                    <label style="font-size:15px;font-weight:600;">Tên độc giả</label>
                    <input type="text" name="FullName" value="{{ old('FullName') }}" placeholder="Nhập tên..."
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                    @error('FullName')<small style="color:#e74c3c;">{{ $message }}</small>@enderror
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Chức vụ</label>
                    <input type="text" name="Status" value="{{ old('Status', 'Sinh viên') }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Giới tính</label>
                    <select name="gender" style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                        <option value="Nam">Nam</option>
                        <option value="Nữ">Nữ</option>
                    </select>
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Năm sinh</label>
                    <input type="date" name="DateOfBirth" value="{{ old('DateOfBirth') }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Số điện thoại</label>
                    <input type="text" name="Phone" value="{{ old('Phone') }}" placeholder="Nhập SĐT..."
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                    @error('Phone')<small style="color:#e74c3c;">{{ $message }}</small>@enderror
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Email</label>
                    <input type="email" name="Email" value="{{ old('Email') }}" placeholder="Nhập email..."
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                    @error('Email')<small style="color:#e74c3c;">{{ $message }}</small>@enderror
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Ngành</label>
                    <select name="MajorID" style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                        <option value="">-- Chọn ngành --</option>
                        @foreach($majors as $major)
                            <option value="{{ $major->MajorID }}">{{ $major->MajorName }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Lớp</label>
                    <select name="classID" style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                        <option value="">-- Chọn lớp --</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->classID }}">{{ $class->className }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="margin-top:20px;">
                <label style="font-size:15px;font-weight:600;">Địa chỉ</label>
                <input type="text" name="Address" value="{{ old('Address') }}" placeholder="Nhập địa chỉ..."
                       style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
            </div>
            <div style="margin-top:20px;">
                <label style="font-size:15px;font-weight:600;">Quê quán</label>
                <input type="text" name="hometown" value="{{ old('hometown') }}" placeholder="Nhập quê quán..."
                       style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
            </div>
            <div style="margin-top:20px;">
                <label style="font-size:15px;font-weight:600;">Ảnh đại diện</label>
                <input type="file" name="image" accept="image/*"
                       style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
            </div>
            <div style="display:flex;gap:12px;margin-top:28px;">
                <a href="{{ route('admin.readers.index') }}"
                   style="background:#1a7abf;color:#fff;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:700;">Quay về</a>
                <button type="submit"
                        style="background:#1a7abf;color:#fff;padding:12px 28px;border-radius:8px;border:none;cursor:pointer;font-weight:700;">Lưu</button>
            </div>
        </form>
    </div>
@endsection
