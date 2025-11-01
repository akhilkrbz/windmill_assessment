<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Jobs\SendTrialExpiredEmail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProcessExpiredTrials extends Command
{
    protected $signature = 'trials:process';
    protected $description = 'Detect expired trials and convert them to paid accounts';

    public function handle()
    {
        $this->info('Checking for expired trials...');

        // Example: users with expired trial and not yet converted
        $expiredUsers = User::where('trial_ends_at', '<', Carbon::now())
            ->where('is_paid', false)
            ->get();

        if ($expiredUsers->isEmpty()) {
            $this->info('No expired trials found.');
            return Command::SUCCESS;
        }

        DB::transaction(function () use ($expiredUsers) {
            foreach ($expiredUsers as $user) {
                // Convert to paid
                $user->update(['is_paid' => true]);

                // Dispatch queued job for email
                SendTrialExpiredEmail::dispatch($user);
            }
        });

        $this->info("Processed {$expiredUsers->count()} expired trial(s).");
        return Command::SUCCESS;
    }
}
