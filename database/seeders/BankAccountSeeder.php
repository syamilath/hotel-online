<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use Illuminate\Database\Seeder;

class BankAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Use upsert to prevent duplicates
        BankAccount::upsert(
            [
                [
                    'bank_name' => 'BCA',
                    'account_number' => '1234567890',
                    'account_holder_name' => 'Essence Hotel',
                    'description' => 'PT. Essence Hotel Indonesia',
                    'is_active' => true,
                ],
                [
                    'bank_name' => 'Mandiri',
                    'account_number' => '1000123456789',
                    'account_holder_name' => 'Essence Hotel',
                    'description' => 'Rekening Mandiri Essence Hotel',
                    'is_active' => true,
                ],
                [
                    'bank_name' => 'BNI',
                    'account_number' => '0012345678',
                    'account_holder_name' => 'Essence Hotel',
                    'description' => 'PT. Essence Hotel (BNI)',
                    'is_active' => true,
                ],
            ],
            ['bank_name', 'account_number'], // Unique columns to match
            ['account_holder_name', 'description', 'is_active'] // Columns to update if exists
        );
    }
}
