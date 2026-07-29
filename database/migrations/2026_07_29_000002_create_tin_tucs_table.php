<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tin_tucs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('danh_muc_id')->nullable()->constrained('danh_mucs')->onDelete('cascade');
            $table->string('tieude', 200);
            $table->string('tomtat', 300)->nullable();
            $table->text('noidung');
            $table->string('hinhanh', 100)->nullable();
            $table->dateTime('ngaydang')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tin_tucs');
    }
};
