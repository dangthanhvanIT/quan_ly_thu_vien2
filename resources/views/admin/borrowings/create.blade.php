@extends('admin.layouts.main')
@section('content')
    <h1 style="font-size:26px;font-weight:800;margin-bottom:28px;">THÊM MỚI MƯỢN SÁCH</h1>

    <div style="background:#fff;border-radius:16px;padding:32px;max-width:800px;">
        <form method="POST" action="{{ route('admin.borrowings.store') }}">
            @csrf

            {{-- Datalist độc giả --}}
            <datalist id="readerList">
                @foreach($readers as $r)
                    <option value="{{ $r->FullName }}" data-id="{{ $r->ReadID }}">
                @endforeach
            </datalist>

            {{-- Datalist thủ thư --}}
            <datalist id="librarianList">
                @foreach($librarians as $l)
                    <option value="{{ $l->FullName }}" data-id="{{ $l->LibrarianID }}">
                @endforeach
            </datalist>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

                {{-- Độc giả --}}
                <div>
                    <label style="font-size:15px;font-weight:600;">Độc giả</label>
                    <input type="text" id="readerInput" list="readerList"
                           placeholder="Gõ tên độc giả..."
                           onchange="setReaderId(this.value)"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                    <input type="hidden" name="ReadID" id="ReadID">
                    @error('ReadID')<small style="color:#e74c3c">{{ $message }}</small>@enderror
                </div>

                {{-- Thủ thư --}}
                <div>
                    <label style="font-size:15px;font-weight:600;">Thủ thư</label>
                    <input type="text" id="librarianInput" list="librarianList"
                           placeholder="Gõ tên thủ thư..."
                           onchange="setLibrarianId(this.value)"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                    <input type="hidden" name="LibrarianID" id="LibrarianID">
                    @error('LibrarianID')<small style="color:#e74c3c">{{ $message }}</small>@enderror
                </div>

                {{-- Bản sao sách --}}
                <div>
                    <label style="font-size:15px;font-weight:600;">Chọn sách (bản sao)</label>
                    <select name="CopyID"
                            style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                        <option value="">-- Chọn bản sao --</option>
                        @foreach($copies as $copy)
                            <option value="{{ $copy->CopyID }}">
                                {{ $copy->Title }} | Mã: {{ $copy->CopyCode }} | Tình trạng: {{ $copy->book_condition }}
                            </option>
                        @endforeach
                    </select>
                    @error('CopyID')<small style="color:#e74c3c">{{ $message }}</small>@enderror
                </div>

                {{-- Hạn trả --}}
                <div>
                    <label style="font-size:15px;font-weight:600;">Hạn trả</label>
                    <input type="date" name="DueDate"
                           style="width:100%;padding:12px;border:1.5px solid #ddd;border-radius:10px;font-size:14px;margin-top:8px;">
                    @error('DueDate')<small style="color:#e74c3c">{{ $message }}</small>@enderror
                </div>

                {{-- Tình trạng sách trước khi mượn --}}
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
                <a href="{{ route('admin.borrowings.index') }}"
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
        // Map tên → ID độc giả
        const readers = {
            @foreach($readers as $r)
            "{{ $r->FullName }}": {{ $r->ReadID }},
            @endforeach
        };

        // Map tên → ID thủ thư
        const librarians = {
            @foreach($librarians as $l)
            "{{ $l->FullName }}": {{ $l->LibrarianID }},
            @endforeach
        };

        function setReaderId(name) {
            document.getElementById('ReadID').value = readers[name] || '';
        }

        function setLibrarianId(name) {
            document.getElementById('LibrarianID').value = librarians[name] || '';
        }
    </script>

@endsection
