<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Schedual;

class UpdateCurrentWeekNumber extends Command
{
    // The name and signature of the console command
    protected $signature = 'scheduals:update-week-number';

    // The console command description
    protected $description = 'Increment CurrentWeekNumber for all scheduals every Friday';

    // Create a new command instance
    public function __construct()
    {
        parent::__construct();
    }

    // Execute the console command
    public function handle()
    {
        // Increment the CurrentWeekNumber for all scheduals
        Schedual::query()->increment('CurrentWeekNumber');

        $this->info('CurrentWeekNumber incremented for all scheduals.');
    }
}
