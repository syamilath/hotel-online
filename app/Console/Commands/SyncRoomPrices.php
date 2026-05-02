<?php

namespace App\Console\Commands;

use App\Models\Room;
use Illuminate\Console\Command;

class SyncRoomPrices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:room-prices {--force : Skip confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync room prices from room_type (jika price_per_night kosong atau 0)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 Mengecek harga kamar...');
        
        $rooms = Room::with('type')->get();
        $updated = 0;
        $skipped = 0;

        foreach ($rooms as $room) {
            // Jika price_per_night kosong atau 0, ambil dari room_type
            if (!$room->price_per_night && $room->type) {
                $room->update(['price_per_night' => $room->type->price]);
                $this->line("  ✓ Kamar {$room->room_number} → Rp " . number_format($room->type->price, 0, ',', '.'));
                $updated++;
            } elseif ($room->price_per_night) {
                $skipped++;
            }
        }

        $this->info("\n📊 Hasil:");
        $this->line("  ✓ Updated: {$updated} kamar");
        $this->line("  ⊘ Sudah ada: {$skipped} kamar");
        $this->info("✅ Selesai!");

        return Command::SUCCESS;
    }
}
