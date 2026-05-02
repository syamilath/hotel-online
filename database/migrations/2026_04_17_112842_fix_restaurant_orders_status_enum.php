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
        // First, convert any 'paid' status to 'confirmed'
        DB::table('restaurant_orders')->where('status', 'paid')->update(['status' => 'confirmed']);
        
        // Then remove 'paid' from the enum
        DB::statement("ALTER TABLE `restaurant_orders` MODIFY `status` ENUM('pending', 'ordered', 'confirmed') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert the enum to include 'paid'
        DB::statement("ALTER TABLE `restaurant_orders` MODIFY `status` ENUM('pending', 'ordered', 'confirmed', 'paid') DEFAULT 'pending'");
        
        // Convert back to 'paid' if needed
        DB::table('restaurant_orders')->where('status', 'confirmed')->update(['status' => 'paid']);
    }
};

