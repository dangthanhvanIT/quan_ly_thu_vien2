<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->integer('fine')->default(0)->after('renewed');
        });

        DB::statement("ALTER TABLE borrowings MODIFY COLUMN status ENUM('Chờ duyệt','Đang mượn','Đã trả','Quá hạn') DEFAULT 'Chờ duyệt'");
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropColumn('fine');
        });
    }
};
