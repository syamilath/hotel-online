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
        Schema::table('payments', function (Blueprint $table) {
            $table->string('payment_method')->default('cash')->after('payment_status');
            $table->string('payment_proof_path')->nullable()->after('payment_method');
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending')->after('payment_proof_path');
            $table->text('verification_note')->nullable()->after('verification_status');
            $table->unsignedBigInteger('verified_by')->nullable()->after('verification_note');
            $table->timestamp('verified_at')->nullable()->after('verified_by');
            $table->unsignedBigInteger('bank_account_id')->nullable()->after('verified_at');

            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('bank_account_id')->references('id')->on('bank_accounts')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeignKeyIfExists('payments_verified_by_foreign');
            $table->dropForeignKeyIfExists('payments_bank_account_id_foreign');
            $table->dropColumn([
                'payment_method',
                'payment_proof_path',
                'verification_status',
                'verification_note',
                'verified_by',
                'verified_at',
                'bank_account_id'
            ]);
        });
    }
};
