<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class MakeAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:admin {--email=} {--name=} {--password=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new admin user or make existing user admin';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->option('email') ?: $this->ask('Email address');
        $name = $this->option('name') ?: $this->ask('Full name (optional, tekan Enter jika skip)', 'Admin');
        $password = $this->option('password') ?: $this->secret('Password');

        // Validasi email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('❌ Email tidak valid!');
            return Command::FAILURE;
        }

        // Cek apakah user sudah ada
        $user = User::where('email', $email)->first();

        if ($user) {
            // Update existing user to admin
            $user->update([
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
            $this->info("✅ User '{$email}' berhasil dijadikan Admin!");
        } else {
            // Create new admin user
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
            $this->info("✅ Admin user '{$email}' berhasil dibuat!");
        }

        $this->info("📧 Email: $email");
        $this->info("🔐 Password: $password");

        return Command::SUCCESS;
    }
}
