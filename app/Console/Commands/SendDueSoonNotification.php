<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\DueSoonMail;
use Carbon\Carbon;

class SendDueSoonNotification extends Command
{
    protected $signature   = 'library:send-due-soon';
    protected $description = 'Gửi email nhắc nhở sinh viên sắp đến hạn trả sách';

    public function handle()
    {
        $today    = Carbon::today();
        $threeDays = $today->copy()->addDays(3);

        // Lấy phiếu mượn còn hạn trong 3 ngày tới
        $borrows = DB::table('borrowings')
            ->join('readers', 'borrowings.ReadID', '=', 'readers.ReadID')
            ->join('borrowdetail', 'borrowings.borrowingsID', '=', 'borrowdetail.borrowingsID')
            ->join('book_copy', 'borrowdetail.CopyID', '=', 'book_copy.CopyID')
            ->join('book', 'book_copy.Book_ID', '=', 'book.Book_ID')
            ->where('borrowings.status', 'Đang mượn')
            ->whereNull('borrowings.ReturnDate')
            ->whereBetween('borrowings.DueDate', [$today, $threeDays])
            ->select(
                'readers.FullName',
                'readers.Email',
                'book.Title',
                'borrowings.DueDate'
            )
            ->get();

        foreach ($borrows as $borrow) {
            if (!$borrow->Email) continue;

            $daysLeft = $today->diffInDays(Carbon::parse($borrow->DueDate));

            Mail::to($borrow->Email)->send(new DueSoonMail(
                $borrow->FullName,
                $borrow->Title,
                $borrow->DueDate,
                $daysLeft
            ));
        }

        $this->info("Đã gửi {$borrows->count()} email nhắc nhở.");
    }
}
