<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\overrideAttendanceModel;

class ReflectAttendanceOverridesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:reflect-overrides 
                            {from_date : The start date in YYYY-MM-DD format} 
                            {to_date : The end date in YYYY-MM-DD format} 
                            {--override_type=All : Override mode (All, Graythr, Bravery App)} 
                            {--emp_code= : Specific employee code to reflect (optional)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reflects saved attendance overrides from history into actual tables (greythr_daily_muster & swipes) for a date range.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $fromDate = $this->argument('from_date');
        $toDate = $this->argument('to_date');
        $overrideType = $this->option('override_type') ?: 'All';
        $empCode = $this->option('emp_code');

        $this->info("Reflecting attendance overrides from {$fromDate} to {$toDate} (Mode: {$overrideType})...");

        $model = new overrideAttendanceModel();
        $result = $model->reflectOverridesToActualTable($fromDate, $toDate, $overrideType, $empCode);

        if ($result['success']) {
            $this->info($result['message']);
            $this->table(
                ['Metric', 'Value'],
                [
                    ['Total Overrides Found', $result['total_found']],
                    ['Successfully Reflected', $result['reflected_count']],
                    ['Failed Count', $result['failed_count']],
                    ['From Date', $result['from_date']],
                    ['To Date', $result['to_date']],
                ]
            );
            return Command::SUCCESS;
        } else {
            $this->error($result['message']);
            return Command::FAILURE;
        }
    }
}
