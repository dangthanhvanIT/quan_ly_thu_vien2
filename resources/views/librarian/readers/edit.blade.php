@extends('librarian.layouts.main')
@section('content')

    <div style="display:flex;align-items:center;gap:12px;margin-bottom:24px;">
        <a href="{{ route('librarian.readers.index') }}"
           style="background:#eee;color:#444;padding:8px 14px;border-radius:8px;text-decoration:none;font-size:13px;">
            ← Quay lại
        </a>
        <h1 style="font-size:24px;font-weight:800;">HIỆU CHỈNH ĐỘC GIẢ</h1>
    </div>

    @if(session('success'))
        <div style="background:#d4edda;color:#155724;padding:12px;border-radius:8px;margin-bottom:16px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background:#fff;border-radius:16px;padding:32px;max-width:800px;">
        <form method="POST" action="{{ route('librarian.readers.update', $reader->ReadID) }}"
              enctype="multipart/form-data">
            @csrf @method('PUT')

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div>
                    <label style="font-size:15px;font-weight:600;">Tên độc giả</label>
                    <input type="text" name="FullName" value="{{ $reader->FullName }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                    @error('FullName')<small style="color:#e74c3c;">{{ $message }}</small>@enderror
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Số điện thoại</label>
                    <input type="text" name="Phone" value="{{ $reader->Phone }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Email</label>
                    <input type="email" name="Email" value="{{ $reader->Email }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                    @error('Email')<small style="color:#e74c3c;">{{ $message }}</small>@enderror
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Giới tính</label>
                    <select name="gender"
                            style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                        <option value="Nam" {{ ($reader->gender ?? '') == 'Nam' ? 'selected' : '' }}>Nam</option>
                        <option value="Nữ"  {{ ($reader->gender ?? '') == 'Nữ'  ? 'selected' : '' }}>Nữ</option>
                    </select>
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Ngày sinh</label>
                    <input type="date" name="DateOfBirth" value="{{ $reader->DateOfBirth }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Loại độc giả</label>
                    <select name="Status"
                            style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                        <option value="Sinh viên"  {{ ($reader->Status ?? '') == 'Sinh viên'  ? 'selected' : '' }}>Sinh viên</option>
                        <option value="Giảng viên" {{ ($reader->Status ?? '') == 'Giảng viên' ? 'selected' : '' }}>Giảng viên</option>
                        <option value="Cán bộ"     {{ ($reader->Status ?? '') == 'Cán bộ'     ? 'selected' : '' }}>Cán bộ</option>
                        <option value="Khác"       {{ ($reader->Status ?? '') == 'Khác'       ? 'selected' : '' }}>Khác</option>
                    </select>
                </div>
            </div>
            <div>
                <label>Ngành</label>
                <select name="MajorID"
                        style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                    <option value="">-- Chọn ngành --</option>
                    @foreach($majors as $major)
                        <option value="{{ $major->MajorID }}"
                            {{ $reader->MajorID == $major->MajorID ? 'selected' : '' }}>
                            {{ $major->MajorName }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Lớp học</label>
                <select name="classID"
                        style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                    <option value="">-- Chọn lớp học --</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->classID }}"
                            {{ $reader->classID == $class->classID ? 'selected' : '' }}>
                            {{ $class->className }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-top:20px;">
                <label style="font-size:15px;font-weight:600;">Địa chỉ</label>
                <input type="text" name="Address" value="{{ $reader->Address ?? '' }}"
                       style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
            </div>
            <div style="margin-top:20px;">
                <label style="font-size:15px;font-weight:600;">Quê quán</label>
                <input type="text"
                       name="hometown"
                       value="{{ $reader->hometown }}"
                       style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
            </div>

            <div style="margin-top:20px;">
                <label style="font-size:15px;font-weight:600;">Ảnh đại diện</label><br>
                @php $img = $reader->image ?? null; @endphp
                @if($img)
                    <img src="{{ asset('storage/'.$img) }}"
                         style="width:60px;height:60px;border-radius:50%;object-fit:cover;margin:8px 0;display:block;">
                @endif
                <input type="file" name="image" accept="image/*"
                       style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
            </div>

            <div style="display:flex;gap:12px;margin-top:28px;">
                <a href="{{ route('librarian.readers.index') }}"
                   style="background:#6c757d;color:#fff;padding:12px 28px;border-radius:8px;text-decoration:none;font-weight:700;">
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
