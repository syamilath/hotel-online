<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class UpdateRoomPricesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update semua rooms dengan harga dari room_type mereka
        $rooms = Room::with('type')->get();

        foreach ($rooms as $room) {
            if ($room->type) {
                $room->update(['price_per_night' => $room->type->price]);
            }
        }
    }
}
