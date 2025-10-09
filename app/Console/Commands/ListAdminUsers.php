<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class ListAdminUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:list';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List all admin users in the HPMS system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $admins = User::where('is_admin', true)->get();

        if ($admins->count() === 0) {
            $this->info('No admin users found.');
            $this->line('');
            $this->info('Create an admin user with: php artisan admin:create');
            return 0;
        }

        $this->info("Found {$admins->count()} admin user(s):");
        $this->line('');

        $this->table(
            ['ID', 'Name', 'Email', 'Role', 'Is Admin', 'Created'],
            $admins->map(function ($user) {
                return [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->role,
                    $user->is_admin ? 'Yes' : 'No',
                    $user->created_at->format('Y-m-d H:i:s'),
                ];
            })->toArray()
        );

        return 0;
    }
}
