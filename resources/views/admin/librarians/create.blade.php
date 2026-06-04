@extends('admin.layouts.main')

@section('content')
    <div class="container">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
            <a href="{{ route('admin.librarians.index') }}"
               style="background:#6c757d;color:#fff;padding:8px 16px;border-radius:8px;text-decoration:none;font-size:13.5px;">
                ← Quay về
            </a>
            <h2 style="font-size:22px;font-weight:800;">THÊM THỦ THƯ MỚI</h2>
        </div>

        @if($errors->any())
            <div style="background:#fdecea;color:#c0392b;border-radius:8px;padding:12px 16px;margin-bottom:20px;">
                <ul style="margin:0;padding-left:16px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div style="background:#fff;border-radius:12px;padding:32px;box-shadow:0 2px 12px rgba(0,0,0,.08);max-width:700px;">
            <form method="POST" action="{{ route('admin.librarians.store') }}" enctype="multipart/form-data">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

                    <div style="grid-column:1/-1;">
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:6px;">Họ và tên <span style="color:red">*</span></label>
                        <input type="text" name="FullName" value="{{ old('FullName') }}"
                               placeholder="Nguyễn Văn A..."
                               style="width:100%;padding:11px 14px;border:2px solid #dde3ea;border-radius:8px;font-size:14px;outline:none;">
                    </div>

                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:6px;">Email <span style="color:red">*</span></label>
                        <input type="email" name="Email" value="{{ old('Email') }}"
                               placeholder="example@gmail.com"
                               style="width:100%;padding:11px 14px;border:2px solid #dde3ea;border-radius:8px;font-size:14px;outline:none;">
                    </div>

                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:6px;">Số điện thoại <span style="color:red">*</span></label>
                        <input type="text" name="Phone" value="{{ old('Phone') }}"
                               placeholder="0912 345 678"
                               style="width:100%;padding:11px 14px;border:2px solid #dde3ea;border-radius:8px;font-size:14px;outline:none;">
                    </div>

                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:6px;">Mật khẩu đăng nhập <span style="color:red">*</span></label>
                        <input type="password" name="password"
                               placeholder="Tối thiểu 6 ký tự..."
                               style="width:100%;padding:11px 14px;border:2px solid #dde3ea;border-radius:8px;font-size:14px;outline:none;">
                        <small style="color:#607d8b;font-size:12px;">Thủ thư dùng mật khẩu này để đăng nhập</small>
                    </div>

                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:6px;">Ngày sinh</label>
                        <input type="date" name="DateOfBirth" value="{{ old('DateOfBirth') }}"
                               style="width:100%;padding:11px 14px;border:2px solid #dde3ea;border-radius:8px;font-size:14px;outline:none;">
                    </div>

                    <div>
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:6px;">Chức vụ</label>
                        <select name="Role"
                                style="width:100%;padding:11px 14px;border:2px solid #dde3ea;border-radius:8px;font-size:14px;outline:none;background:#fff;">
                            <option value="Thủ thư" {{ old('Role')=='Thủ thư' ? 'selected':'' }}>Thủ thư</option>
                            <option value="Trưởng phòng" {{ old('Role')=='Trưởng phòng' ? 'selected':'' }}>Trưởng phòng</option>
                        </select>
                    </div>

                    <div style="grid-column:1/-1;">
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:6px;">Ảnh đại diện</label>
                        <input type="file" name="image" accept="image/*"
                               style="width:100%;padding:11px 14px;border:2px solid #dde3ea;border-radius:8px;font-size:14px;">
                    </div>

                </div>

                <div style="margin-top:24px;display:flex;gap:12px;">
                    <button type="submit"
                            style="background:#1976D2;color:#fff;border:none;padding:12px 28px;border-radius:8px;font-size:14px;font-weight:700;cursor:pointer;">
                        ✅ Thêm thủ thư
                    </button>
                    <a href="{{ route('admin.librarians.index') }}"
                       style="background:#f0f4f8;color:#607d8b;padding:12px 24px;border-radius:8px;text-decoration:none;font-size:14px;font-weight:600;">
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
