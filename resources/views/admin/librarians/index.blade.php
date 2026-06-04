@extends('admin.layouts.main')

@section('content')

    <h1 style="font-size:26px;font-weight:800;margin-bottom:20px;">
        DANH SÁCH THỦ THƯ
    </h1>

    @if(session('success'))
        <div style="background:#d4edda;
                color:#155724;
                padding:12px 16px;
                border-radius:8px;
                margin-bottom:16px;">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.librarians.create') }}"
       style="background:#d4e157;
          color:#555;
          padding:10px 20px;
          border-radius:8px;
          text-decoration:none;
          font-weight:700;
          display:inline-block;
          margin-bottom:20px;">

        Thêm mới

    </a>

    <div style="overflow-x:auto;">

        <table style="width:100%;
                  border-collapse:collapse;
                  background:#fff;
                  border-radius:12px;
                  overflow:hidden;">

            <thead>

            <tr style="background:#f8f9fa;height:55px;">

                <th style="padding:10px 14px;
                       font-size:13px;
                       color:#666;
                       text-align:center;">
                    MÃ THỦ THƯ
                </th>

                <th style="padding:10px 14px;
                       font-size:13px;
                       color:#666;
                       text-align:center;">
                    TÊN
                </th>

                <th style="padding:10px 14px;
                       font-size:13px;
                       color:#666;
                       text-align:center;">
                    ẢNH
                </th>

                <th style="padding:10px 14px;
                       font-size:13px;
                       color:#666;
                       text-align:center;">
                    CHỨC VỤ
                </th>

                <th style="padding:10px 14px;
                       font-size:13px;
                       color:#666;
                       text-align:center;">
                    PHONE
                </th>

                <th style="padding:10px 14px;
                       font-size:13px;
                       color:#666;
                       text-align:center;">
                    EMAIL
                </th>

                <th style="padding:10px 14px;
                       font-size:13px;
                       color:#666;
                       text-align:center;">
                    CHỨC NĂNG
                </th>

            </tr>

            </thead>

            <tbody>

            @foreach($librarians as $lib)

                <tr style="border-top:1px solid #eee;height:60px;">

                    <td style="padding:10px 14px;text-align:center;">
                        {{ $lib->LibrarianID }}
                    </td>

                    <td style="padding:10px 14px;text-align:center;">
                        {{ $lib->FullName }}
                    </td>

                    <td style="padding:10px 14px;text-align:center;">

                        @if(isset($lib->image))<img src="{{ asset('storage/'.$lib->image) }}"
                         style="width:40px;
                                    height:40px;
                                    border-radius:50%;
                                    object-fit:cover;
                                    display:block;
                                    margin:auto;">

                        @else

                            <div style="width:40px;
                                    height:40px;
                                    border-radius:50%;
                                    background:#c8e6f5;
                                    line-height:40px;
                                    text-align:center;
                                    font-weight:700;
                                    color:#1a7abf;
                                    margin:auto;">

                                {{ substr($lib->FullName, 0, 1) }}

                            </div>

                        @endif

                    </td>

                    <td style="padding:10px 14px;text-align:center;">
                        {{ $lib->Role }}
                    </td>

                    <td style="padding:10px 14px;text-align:center;">
                        {{ $lib->Phone }}
                    </td>

                    <td style="padding:10px 14px;text-align:center;">
                        {{ $lib->Email }}
                    </td>

                    <td style="padding:10px 14px;text-align:center;">

                        <a href="{{ route('admin.librarians.edit', $lib->LibrarianID) }}"
                           style="background:#1a7abf;
                              color:#fff;
                              padding:5px 10px;
                              border-radius:6px;
                              text-decoration:none;
                              font-size:13px;">

                            ✏️

                        </a>

                        <form method="POST"
                              action="{{ route('admin.librarians.destroy', $lib->LibrarianID) }}"
                              style="display:inline;"
                              onsubmit="return confirm('Xóa thủ thư này?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    style="background:#e74c3c;
                                       color:#fff;
                                       padding:5px 10px;
                                       border-radius:6px;
                                       border:none;
                                       cursor:pointer;
                                       font-size:13px;">

                                🗑️

                            </button>

                        </form>

                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

    <div style="margin-top:16px;">
        {{ $librarians->links() }}
    </div>

@endsection
