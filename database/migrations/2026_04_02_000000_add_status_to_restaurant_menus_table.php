<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurant_menus', function (Blueprint $table) {
            $table->enum('status', ['available', 'unavailable'])->default('available')->after('foto_url');
        });
    }

    public function down(): void
    {
        Schema::table('restaurant_menus', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};