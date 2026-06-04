<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CheckOverdueBooks extends Command
{
    protected $signature   = 'library:check-overdue';
    protected $description = 'Tự động tính tiền phạt và cập nhật trạng thái quá hạn';

    public function handle()
    {
        $today = Carbon::today();

        // Lấy tất cả phiếu đang mượn mà đã quá hạn
        $overdues = DB::table('borrowings')
            ->whereIn('status', ['Đang mượn', 'Quá hạn'])
            ->whereNull('ReturnDate')
            ->where('DueDate', '<', $today)
            ->get();

        foreach ($overdues as $borrow) {
            $daysLate = Carbon::parse($borrow->DueDate)->diffInDays($today);
            $fine     = $daysLate * 5000;

            DB::table('borrowings')
                ->where('borrowingsID', $borrow->borrowingsID)
                ->update([
                    'status' => 'Quá hạn',
                    'fine'   => $fine,
                ]);
        }

        $this->info("Đã cập nhật {$overdues->count()} phiếu quá hạn.");
    }
}
