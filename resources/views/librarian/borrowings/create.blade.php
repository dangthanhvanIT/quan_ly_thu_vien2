@extends('librarian.layouts.main')
@section('content')
    <h1 style="font-size:26px;font-weight:800;margin-bottom:28px;">THÊM PHIẾU MƯỢN TRỰC TIẾP</h1>

    <div style="background:#fff;border-radius:16px;padding:32px;max-width:800px;">
        <form method="POST" action="{{ route('librarian.borrowings.store') }}">
            @csrf

            <datalist id="readerList">
                @foreach($readers as $r)
                    <option value="{{ $r->FullName }}">
                @endforeach
            </datalist>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

                <div>
                    <label style="font-size:15px;font-weight:600;">Độc giả</label>
                    <input type="text" id="readerInput" list="readerList"
                           placeholder="Gõ tên độc giả..."
                           onchange="setReaderId(this.value)"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                    <input type="hidden" name="ReadID" id="ReadID">
                    @error('ReadID')<small style="color:#e74c3c">{{ $message }}</small>@enderror
                </div>

                <div>
                    <label style="font-size:15px;font-weight:600;">Chọn sách (bản sao)</label>
                    <select name="CopyID"
                            style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                        <option value="">-- Chọn bản sao --</option>
                        @foreach($copies as $copy)
                            <option value="{{ $copy->CopyID }}">
                                {{ $copy->Title }} | {{ $copy->CopyCode }} | {{ $copy->book_condition }}
                            </option>
                        @endforeach
                    </select>
                    @error('CopyID')<small style="color:#e74c3c">{{ $message }}</small>@enderror
                </div>

                <div>
                    <label style="font-size:15px;font-weight:600;">Hạn trả</label>
                    <input type="date" name="DueDate"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           max="{{ date('Y-m-d', strtotime('+14 days')) }}"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                    @error('DueDate')<small style="color:#e74c3c">{{ $message }}</small>@enderror
                </div>

                <div>
                    <label style="font-size:15px;font-weight:600;">Tình trạng sách trước mượn</label>
                    <select name="BookConditionBefore"
                            style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                        <option value="Tốt">Tốt</option>
                        <option value="Khá">Khá</option>
                        <option value="Trung bình">Trung bình</option>
                    </select>
                </div>

            </div>

            <div style="display:flex;gap:12px;margin-top:28px;">
                <a href="{{ route('librarian.borrowings.index') }}"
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

    <script>
        const readers = {
            @foreach($readers as $r)
            "{{ $r->FullName }}": {{ $r->ReadID }},
            @endforeach
        };
        function setReaderId(name) {
            document.getElementById('ReadID').value = readers[name] || '';
        }
    </script>
@endsection
