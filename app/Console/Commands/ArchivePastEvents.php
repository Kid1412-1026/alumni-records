<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Console\Scheduling\Schedule;
use App\Models\Event;
use Carbon\Carbon;

class ArchivePastEvents extends Command
{
    protected $signature = 'events:archive';
    protected $description = 'Archive past events based on end date';

    public function handle()
    {
        $now = Carbon::now();

        // Example: add a boolean column `is_archived` to the events table
        $archivedCount = Event::where('event_date', '<', $now)
            ->where('is_archived', false)
            ->update(['is_archived' => true]);

        $this->info("Archived {$archivedCount} events.");
    }

    public function schedule(Schedule $schedule): void
    {
        $schedule->command(static::class)->daily();
    }
}
