<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\GatePass;
use App\Models\LeavePass;

class ExpirePassesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'passes:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically expire unused passes after their approved time';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Expire gate passes if:
        // 1. Student has returned (actual_entry_time exists)
        // 2. Student hasn't gone out (no actual_exit_time) AND past entry time
        $expiredGatePasses = GatePass::where('status', 'approved')
            ->where('is_expired', false)
            ->where(function($query) {
                $query->whereNotNull('actual_entry_time')
                      ->orWhere(function($q) {
                          $q->whereNull('actual_exit_time')
                            ->where('to_datetime', '<', now());
                      });
            })
            ->update(['is_expired' => true]);

        // Expire leave passes (past return date)
        $expiredLeavePasses = LeavePass::where('status', 'approved')
            ->where('is_expired', false)
            ->where('to_date', '<', now()->toDateString())
            ->update(['is_expired' => true]);

        $this->info("Expired {$expiredGatePasses} gate pass(es) and {$expiredLeavePasses} leave pass(es)");
        
        return Command::SUCCESS;
    }
}
