<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();          // TRX-...
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('transacted_at')->index(); // Tanggal/waktu transaksi
            $table->unsignedBigInteger('total_price');  // total sebelum bayar
            $table->unsignedBigInteger('paid_amount')->default(0);   // opsional
            $table->unsignedBigInteger('change_amount')->default(0); // opsional
            $table->string('status')->default('completed'); // completed/cancelled
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('transactions');
    }
};