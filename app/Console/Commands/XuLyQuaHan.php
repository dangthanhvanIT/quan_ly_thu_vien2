<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class XuLyQuaHan extends Command
{
    protected $signature   = 'thuVien:xuLyQuaHan';
    protected $description = 'Tự động cập nhật trạng thái quá hạn và tính phạt';

    public function handle()
    {
        $today = Carbon::now()->toDateString();

        $sachs = DB::table('borrowings')
            ->whereRaw("status = 'Đang mượn'")
            ->whereDate('DueDate', '<=', $today)
            ->get();

        foreach ($sachs as $sach) {
            $soNgayTre = Carbon::parse($sach->DueDate)->diffInDays($today);
            $tienPhat  = $soNgayTre * 1000;

            DB::table('borrowings')
                ->where('borrowingsID', $sach->borrowingsID)
                ->update([
                    'status' => 'Quá hạn',
                    'fine'   => $tienPhat,
                ]);
        }

        $this->info('Đã cập nhật ' . count($sachs) . ' phiếu quá hạn!');
    }
}
