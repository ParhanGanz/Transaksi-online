<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('subtotal')->default(0)->after('transacted_at');
            $table->unsignedBigInteger('discount_total')->default(0)->after('subtotal');
        });

        Schema::table('transaction_items', function (Blueprint $table) {
            $table->unsignedBigInteger('discount_amount')->default(0)->after('subtotal');
            $table->unsignedBigInteger('final_subtotal')->default(0)->after('discount_amount');
        });
    }

    public function down(): void {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'discount_total']);
        });

        Schema::table('transaction_items', function (Blueprint $table) {
            $table->dropColumn(['discount_amount', 'final_subtotal']);
        });
    }
};