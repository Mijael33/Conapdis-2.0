<?php

namespace App\Console\Commands;

use App\Models\EmailLog;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MarkStaleEmailLogs extends Command
{
    protected $signature = 'email-logs:mark-stale {--minutes=30 : Minutes to consider as stale}';

    protected $description = 'Mark email logs stuck in sending state as failed due to timeout';

    public function handle(): int
    {
        $minutes = (int) $this->option('minutes');
        $threshold = Carbon::now()->subMinutes($minutes);

        $affected = EmailLog::where('status', 'sending')
            ->where('created_at', '<=', $threshold)
            ->update([
                'status' => 'failed',
                'failed_at' => now(),
                'error' => 'Timeout after ' . $minutes . ' minutes without confirmation of sending.',
            ]);

        $this->info("Marked {$affected} email(s) as failed.");
        return Command::SUCCESS;
    }
}
