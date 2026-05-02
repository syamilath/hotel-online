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
        // Change payment_method enum first to include transfer, card, ewallet
        // This allows us to change the values
        DB::statement("ALTER TABLE restaurant_orders MODIFY payment_method ENUM('cash', 'card', 'transfer', 'ewallet') NOT NULL DEFAULT 'cash'");
        
        // Then update all existing 'cash' values to 'card'
        DB::table('restaurant_orders')->where('payment_method', 'cash')->update(['payment_method' => 'card']);
        
        // Finally, remove 'cash' from the enum
        DB::statement("ALTER TABLE restaurant_orders MODIFY payment_method ENUM('card', 'transfer', 'ewallet') NOT NULL DEFAULT 'card'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert the enum to include 'cash' temporarily
        DB::statement("ALTER TABLE restaurant_orders MODIFY payment_method ENUM('cash', 'card', 'transfer', 'ewallet') NOT NULL DEFAULT 'cash'");
        
        // Convert all values back to 'cash'
        DB::table('restaurant_orders')->where('payment_method', 'card')->update(['payment_method' => 'cash']);
        DB::table('restaurant_orders')->where('payment_method', 'transfer')->update(['payment_method' => 'cash']);
        DB::table('restaurant_orders')->where('payment_method', 'ewallet')->update(['payment_method' => 'cash']);
        
        // Remove non-cash values from enum
        DB::statement("ALTER TABLE restaurant_orders MODIFY payment_method ENUM('cash') NOT NULL DEFAULT 'cash'");
    }
};
