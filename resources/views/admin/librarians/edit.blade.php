@extends('admin.layouts.main')
@section('content')
    <h1 style="font-size:26px;font-weight:800;margin-bottom:28px;">HIỆU CHỈNH THỦ THƯ</h1>
    <div style="background:#fff;border-radius:16px;padding:32px;max-width:800px;">
        <form method="POST" action="{{ route('admin.librarians.update', $librarian->LibrarianID) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div>
                    <label style="font-size:15px;font-weight:600;">Tên thủ thư</label>
                    <input type="text" name="FullName" value="{{ $librarian->FullName }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Chức vụ</label>
                    <input type="text" name="Role" value="{{ $librarian->Role }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Ngày sinh</label>
                    <input type="date" name="DateOfBirth" value="{{ $librarian->DateOfBirth }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Số điện thoại</label>
                    <input type="text" name="Phone" value="{{ $librarian->Phone }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Email</label>
                    <input type="email" name="Email" value="{{ $librarian->Email }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
            </div>
            <div style="margin-top:20px;">
                <label style="font-size:15px;font-weight:600;">Ảnh đại diện</label><br>
                @if($librarian->image)
                    <img src="{{ asset('storage/'.$librarian->image) }}"
                         style="width:60px;height:60px;border-radius:50%;object-fit:cover;margin:8px 0;">
                @endif
                <input type="file" name="image" accept="image/*"
                       style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
            </div>
            <div style="display:flex;gap:12px;margin-top:28px;">
                <a href="{{ route('admin.librarians.index') }}"
                   style="background:#1a7abf;color:#fff;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:700;">Quay về</a>
                <button type="submit"
                        style="background:#1a7abf;color:#fff;padding:12px 28px;border-radius:8px;border:none;cursor:pointer;font-weight:700;">Lưu</button>
            </div>
        </form>
    </div>
@endsection
