<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id('BorrowID');
            $table->unsignedBigInteger('ReaderID');
            $table->unsignedBigInteger('Book_ID');
            $table->date('BorrowDate');
            $table->date('DueDate');
            $table->date('ReturnDate')->nullable();
            $table->string('Status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
