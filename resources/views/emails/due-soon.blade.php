@component('mail::message')
    # Nhắc nhở trả sách

    Xin chào **{{ $readerName }}**,

    Bạn đang mượn sách **"{{ $bookTitle }}"** và sắp đến hạn trả.

    @component('mail::panel')
        📅 **Hạn trả:** {{ \Carbon\Carbon::parse($dueDate)->format('d/m/Y') }}
        ⏳ **Còn lại:** {{ $daysLeft }} ngày
    @endcomponent

    Vui lòng trả sách đúng hạn để tránh bị phạt **5.000đ/ngày** quá hạn.

    Nếu cần thêm thời gian, bạn có thể gia hạn 1 lần trên hệ thống.

    @component('mail::button', ['url' => url('/muon-sach'), 'color' => 'blue'])
        Xem lịch sử mượn
    @endcomponent

    Trân trọng,
    **Thư Viện Tạ Quang Bửu**
@endcomponent
