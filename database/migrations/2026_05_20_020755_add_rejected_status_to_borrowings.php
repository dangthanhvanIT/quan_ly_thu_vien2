<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE borrowings MODIFY COLUMN status
            ENUM('Chờ duyệt','Đang mượn','Đã trả','Quá hạn','Từ chối')
            DEFAULT 'Chờ duyệt'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE borrowings MODIFY COLUMN status
            ENUM('Chờ duyệt','Đang mượn','Đã trả','Quá hạn')
            DEFAULT 'Chờ duyệt'");
    }
};
