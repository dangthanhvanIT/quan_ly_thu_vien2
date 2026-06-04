@extends('librarian.layouts.main')

@section('content')

    <h1 style="font-size:26px;font-weight:800;margin-bottom:28px;">
        HIỆU CHỈNH SÁCH
    </h1>

    <div style="background:#fff;border-radius:16px;padding:32px;max-width:800px;">
        <form method="POST"
              action="{{ route('librarian.books.update', $book->Book_ID) }}"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

                <div>
                    <label>Tên sách</label>
                    <input type="text"
                           name="Title"
                           value="{{ $book->Title }}"
                           style="width:100%;padding:12px;border:1px solid #ddd;border-radius:10px;">
                </div>

                <div>
                    <label>Tác giả</label>
                    <input type="text"
                           name="Author"
                           value="{{ $book->Author }}"
                           style="width:100%;padding:12px;border:1px solid #ddd;border-radius:10px;">
                </div>

                <div>
                    <label>Năm xuất bản</label>
                    <input type="number"
                           name="publishYear"
                           value="{{ $book->publishYear }}"
                           style="width:100%;padding:12px;border:1px solid #ddd;border-radius:10px;">
                </div>

                <div>
                    <label>Tổng số lượng</label>
                    <input type="number"
                           name="QuantityTotal"
                           value="{{ $book->QuantityTotal }}"
                           style="width:100%;padding:12px;border:1px solid #ddd;border-radius:10px;">
                </div>

                <div>
                    <label>Số lượng còn</label>
                    <input type="number"
                           name="QuantityAvailable"
                           value="{{ $book->QuantityAvailable }}"
                           style="width:100%;padding:12px;border:1px solid #ddd;border-radius:10px;">
                </div>

                <div>
                    <label>Vị trí kệ</label>
                    <input type="text"
                           name="ShelfLocation"
                           value="{{ $book->ShelfLocation }}"
                           style="width:100%;padding:12px;border:1px solid #ddd;border-radius:10px;">
                </div>

                <div>
                    <label>Thể loại</label>
                    <select name="catID"
                            style="width:100%;padding:12px;border:1px solid #ddd;border-radius:10px;">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->catID }}"
                                    {{ $book->catID == $cat->catID ? 'selected' : '' }}>
                                {{ $cat->CatName }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Nhà xuất bản</label>
                    <select name="PublisherID"
                            style="width:100%;padding:12px;border:1px solid #ddd;border-radius:10px;">
                        @foreach($publishers as $pub)
                            <option value="{{ $pub->PublisherID }}"
                                    {{ $book->PublisherID == $pub->PublisherID ? 'selected' : '' }}>
                                {{ $pub->PublisherName }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div style="margin-top:20px;">
                <label>Mô tả</label>
                <textarea name="Description"
                          rows="4"
                          style="width:100%;padding:12px;border:1px solid #ddd;border-radius:10px;">{{ $book->Description }}</textarea>
            </div>

            <div style="margin-top:20px;">
                <label>Ảnh bìa</label>

                @if($book->image)
                    <br>
                    <img src="{{ asset('storage/'.$book->image) }}"
                         style="width:100px;height:130px;object-fit:cover;margin:10px 0;">
                @endif

                <input type="file"
                       name="image"
                       class="form-control">
            </div>

            <div style="display:flex;gap:12px;margin-top:25px;">
                <a href="{{ route('librarian.books.index') }}"
                   style="background:#6c757d;color:#fff;padding:12px 24px;border-radius:8px;text-decoration:none;">
                    Quay về
                </a>

                <button type="submit"
                        style="background:#1a7abf;color:#fff;padding:12px 24px;border:none;border-radius:8px;">
                    Lưu
                </button>
            </div>

        </form>
    </div>

@endsection
