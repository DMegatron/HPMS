<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create {--email=} {--name=} {--password=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an admin user for the HPMS system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating Admin User for HPMS');
        $this->line('');

        // Get user input
        $email = $this->option('email') ?: $this->ask('Admin Email');
        $name = $this->option('name') ?: $this->ask('Admin Name');
        $password = $this->option('password') ?: $this->secret('Admin Password');

        // Validate email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Invalid email address!');
            return 1;
        }

        // Check if user already exists
        if (User::where('email', $email)->exists()) {
            if ($this->confirm('User with this email already exists. Convert to admin?')) {
                $user = User::where('email', $email)->first();
                $user->update([
                    'role' => 'admin',
                    'is_admin' => true,
                    'name' => $name, // Update name if provided
                ]);
                $this->info("User {$email} has been converted to admin!");
                return 0;
            } else {
                $this->error('Admin creation cancelled.');
                return 1;
            }
        }

        // Create new admin user
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
            'is_admin' => true,
            'email_verified_at' => now(), // Auto-verify admin users
        ]);

        $this->info('');
        $this->info("✅ Admin user created successfully!");
        $this->table(
            ['Field', 'Value'],
            [
                ['ID', $user->id],
                ['Name', $user->name],
                ['Email', $user->email],
                ['Role', $user->role],
                ['Is Admin', $user->is_admin ? 'Yes' : 'No'],
                ['Created', $user->created_at->format('Y-m-d H:i:s')],
            ]
        );

        $this->line('');
        $this->info('The admin can now login at: /login');
        
        return 0;
    }
}
