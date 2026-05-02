<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('restaurant_order_payments', function (Blueprint $table) {
            $table->string('midtrans_transaction_id')->nullable()->after('payment_status');
            $table->string('midtrans_status')->nullable()->after('midtrans_transaction_id');
            $table->timestamp('midtrans_settlement_time')->nullable()->after('midtrans_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant_order_payments', function (Blueprint $table) {
            $table->dropColumn(['midtrans_transaction_id', 'midtrans_status', 'midtrans_settlement_time']);
        });
    }
};
