<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('payments', function (Blueprint $table) {
            // Kita ubah kolom payment_status agar bisa menampung 20 karakter
            // atau gunakan string() tanpa angka untuk default 255 karakter
            $table->string('payment_status', 20)->change();
            
            // Lakukan hal yang sama jika midtrans_status juga bermasalah
            $table->string('midtrans_status', 30)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('payment_status', 10)->change(); // Kembalikan ke asal jika perlu
        });
    }
};

