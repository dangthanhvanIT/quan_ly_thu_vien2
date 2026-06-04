<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DueSoonMail extends Mailable
{
    use Queueable, SerializesModels;

    public $readerName;
    public $bookTitle;
    public $dueDate;
    public $daysLeft;

    public function __construct($readerName, $bookTitle, $dueDate, $daysLeft)
    {
        $this->readerName = $readerName;
        $this->bookTitle  = $bookTitle;
        $this->dueDate    = $dueDate;
        $this->daysLeft   = $daysLeft;
    }

    public function build()
    {
        return $this->subject('⚠️ Nhắc nhở: Sách sắp đến hạn trả')
            ->markdown('emails.due-soon');
    }
}
