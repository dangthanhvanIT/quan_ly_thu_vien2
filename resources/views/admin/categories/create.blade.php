@extends('admin.layouts.main')

@section('content')
    <h1 style="font-size:26px; font-weight:800; margin-bottom:28px;">THÊM MỚI THỂ LOẠI SÁCH</h1>

    <div style="background:#fff; border-radius:16px; padding:32px; max-width:700px;">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            <div style="margin-bottom:20px;">
                <label style="font-size:18px; font-weight:600;">Tên thể loại sách</label>
                <input type="text" name="CatName" value="{{ old('CatName') }}"
                       placeholder="Nhập tên thể loại sách ..."
                       style="width:100%; padding:14px; border:1.5px solid #ddd;
                          border-radius:10px; font-size:14px; margin-top:8px;">
                @error('CatName')
                <small style="color:#e74c3c">{{ $message }}</small>
                @enderror
            </div>

            <div style="display:flex; gap:12px; margin-top:24px;">
                <a href="{{ route('admin.categories.index') }}"
                   style="background:#1a7abf; color:#fff; padding:12px 28px;
                      border-radius:8px; text-decoration:none; font-weight:700;">
                    Quay về
                </a>
                <button type="submit"
                        style="background:#1a7abf; color:#fff; padding:12px 28px;
                           border-radius:8px; border:none; cursor:pointer; font-weight:700;">
                    Lưu
                </button>
            </div>
        </form>
    </div>
@endsection
