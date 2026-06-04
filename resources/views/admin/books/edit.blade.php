@extends('admin.layouts.main')
@section('content')
    <h1 style="font-size:26px;font-weight:800;margin-bottom:28px;">HIỆU CHỈNH SÁCH</h1>
    <div style="background:#fff;border-radius:16px;padding:32px;max-width:800px;">
        <form method="POST" action="{{ route('admin.books.update', $book->Book_ID) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div>
                    <label style="font-size:15px;font-weight:600;">Tên sách</label>
                    <input type="text" name="Title" value="{{ $book->Title }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Tác giả</label>
                    <input type="text" name="Author" value="{{ $book->Author }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Năm xuất bản</label>
                    <input type="number" name="publishYear" value="{{ $book->publishYear }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Tổng số lượng</label>
                    <input type="number" name="QuantityTotal" value="{{ $book->QuantityTotal }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Số lượng còn</label>
                    <input type="number" name="QuantityAvailable" value="{{ $book->QuantityAvailable }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Vị trí kệ</label>
                    <input type="text" name="ShelfLocation" value="{{ $book->ShelfLocation }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Thể loại</label>
                    <select name="catID" style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                        <option value="">-- Chọn thể loại --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->catID }}" {{ $book->catID == $cat->catID ? 'selected' : '' }}>
                                {{ $cat->CatName }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="font-size:15px;font-weight:600;">Nhà xuất bản</label>
                    <select name="PublisherID" style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                        <option value="">-- Chọn NXB --</option>
                        @foreach($publishers as $pub)
                            <option value="{{ $pub->PublisherID }}" {{ $book->PublisherID == $pub->PublisherID ? 'selected' : '' }}>
                                {{ $pub->PublisherName }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="margin-top:20px;">
                <label style="font-size:15px;font-weight:600;">Mô tả</label>
                <textarea name="Description" rows="3"
                          style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">{{ $book->Description }}</textarea>
            </div>
            <div style="margin-top:20px;">
                <label style="font-size:15px;font-weight:600;">Ảnh bìa sách</label><br>
                @if($book->image)
                    <img src="{{ asset('storage/'.$book->image) }}"
                         style="width:80px;height:100px;object-fit:cover;border-radius:6px;margin:8px 0;">
                @endif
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
