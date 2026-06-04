@extends('admin.layouts.main')
@section('content')
    <h1 style="font-size:26px;font-weight:800;margin-bottom:28px;">THÊM SÁCH MỚI</h1>
    <div style="background:#fff;border-radius:16px;padding:32px;max-width:800px;">
        <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div>
                    <label style="font-size:15px;font-weight:600;">Tên sách</label>
                    <input type="text" name="Title" value="{{ old('Title') }}"
                           placeholder="Nhập tên sách..."
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                    @error('Title')<small style="color:#e74c3c">{{ $message }}</small>@enderror
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Tác giả</label>
                    <input type="text" name="Author" value="{{ old('Author') }}"
                           placeholder="Nhập tên tác giả..."
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Năm xuất bản</label>
                    <input type="number" name="publishYear" value="{{ old('publishYear') }}"
                           placeholder="VD: 2024"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Số lượng sách</label>
                    <input type="number" name="QuantityTotal" value="{{ old('QuantityTotal') }}"
                           placeholder="Nhập số lượng..."
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Vị trí kệ</label>
                    <input type="text" name="ShelfLocation" value="{{ old('ShelfLocation') }}"
                           placeholder="VD: A1-01"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Thể loại</label>
                    <select name="catID"
                            style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                        <option value="">-- Chọn thể loại --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->catID }}">{{ $cat->CatName }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Nhà xuất bản</label>
                    <select name="PublisherID"
                            style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                        <option value="">-- Chọn NXB --</option>
                        @foreach($publishers as $pub)
                            <option value="{{ $pub->PublisherID }}">{{ $pub->PublisherName }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Ngành</label>
                    <select name="MajorID"
                            style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                        <option value="">-- Chọn ngành --</option>
                        @foreach($majors as $major)
                            <option value="{{ $major->MajorID }}">{{ $major->MajorName }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="margin-top:20px;">
                <label style="font-size:15px;font-weight:600;">Mô tả</label>
                <textarea name="Description" rows="3" placeholder="Nhập mô tả sách..."
                          style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">{{ old('Description') }}</textarea>
            </div>
            <div style="margin-top:20px;">
                <label style="font-size:15px;font-weight:600;">Ảnh bìa sách</label>
                <input type="file" name="image" accept="image/*"
                       style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
            </div>
            <div style="display:flex;gap:12px;margin-top:28px;">
                <a href="{{ route('admin.books.index') }}"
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
