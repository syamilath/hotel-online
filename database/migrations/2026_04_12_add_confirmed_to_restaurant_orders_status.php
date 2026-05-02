<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify the ENUM to include 'confirmed'
        DB::statement("ALTER TABLE `restaurant_orders` MODIFY `status` ENUM('pending', 'confirmed', 'ordered', 'paid') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `restaurant_orders` MODIFY `status` ENUM('pending', 'ordered', 'paid') DEFAULT 'pending'");
    }
};
