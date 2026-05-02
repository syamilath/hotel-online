<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RoomType;
use App\Models\Room;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create User
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create Room Types
        $deluxe = RoomType::create([
            'name' => 'Deluxe',
            'description' => 'Kamar dengan fasilitas deluxe',
            'price' => 500000.00,
        ]);

        $suite = RoomType::create([
            'name' => 'Suite',
            'description' => 'Kamar suite mewah',
            'price' => 800000.00,
        ]);

        $standard = RoomType::create([
            'name' => 'Standard',
            'description' => 'Kamar standar nyaman',
            'price' => 300000.00,
        ]);

        // Create Rooms
        Room::create([
            'room_type_id' => $deluxe->id,
            'room_number' => '101',
            'status' => 'available',
            'price_per_night' => $deluxe->price,
        ]);

        Room::create([
            'room_type_id' => $deluxe->id,
            'room_number' => '102',
            'status' => 'occupied',
            'price_per_night' => $deluxe->price,
        ]);

        Room::create([
            'room_type_id' => $suite->id,
            'room_number' => '201',
            'status' => 'available',
            'price_per_night' => $suite->price,
        ]);

        Room::create([
            'room_type_id' => $suite->id,
            'room_number' => '202',
            'status' => 'maintenance',
            'price_per_night' => $suite->price,
        ]);

        Room::create([
            'room_type_id' => $standard->id,
            'room_number' => '301',
            'status' => 'available',
            'price_per_night' => $standard->price,
        ]);

        Room::create([
            'room_type_id' => $standard->id,
            'room_number' => '302',
            'status' => 'available',
            'price_per_night' => $standard->price,
        ]);
    }
}
