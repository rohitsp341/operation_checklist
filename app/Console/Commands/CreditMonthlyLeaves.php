<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Http\Controllers\LeaveApplicationController;

class CreditMonthlyLeaves extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'leaves:credit-monthly';

    /**
     * The console command description.
     */
    protected $description = 'Credit monthly leaves to employees on 15th of every month (15th to 14th cycle)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting monthly leave credit process...');

        $currentDate = Carbon::now();
        $clientId = 2; // Your client ID

        // Check if today is April 15th - Financial Year Reset
        if ($currentDate->month == 4 && $currentDate->day == 15) {
            $this->info('🔄 Financial Year Reset - April 15th');
            $this->resetFinancialYear($clientId);
        }

        // Credit period: Previous 15th to Current 14th
        $periodStart = $currentDate->copy()->subMonth()->day(15);
        $periodEnd = $currentDate->copy()->subDay(); // Current 14th

        $this->info("Credit period: {$periodStart->format('Y-m-d')} to {$periodEnd->format('Y-m-d')}");

        // Get all active employees
        $employees = DB::table('employee_registration')
            ->where('client_id', $clientId)
            ->where('status', 1)
            ->get();

        $totalEmployees = $employees->count();
        $credited = 0;
        $skipped = 0;

        $this->info("Processing {$totalEmployees} employees...");

        foreach ($employees as $employee) {
            $empId = $employee->id;
            $empName = $employee->first_name . ' ' . $employee->last_name;

            try {
             
              
                $status = $this->getEmployeeStatus($empId);

                if ($status && ($status['is_probation'] || $status['is_notice_period'] || $status['is_long_leave'])) {
                    $statusText = $status['is_probation'] ? 'Probation' :
                        ($status['is_notice_period'] ? 'Notice Period' : 'Long Leave');
                    $this->warn("⏭️  {$empName} (ID: {$empId}) - Skipped: {$statusText}");
                    Log::info("Employee {$empId}: Skipped credit - {$statusText}");
                    $skipped++;
                    continue;
                }

                // 3. Get adjusted year slab (considers 15th rule)
                $slab = $this->getAdjustedYearSlab($employee->date_of_join, $currentDate, $clientId);

                // 4. Calculate credit amount based on slab
                $creditAmount = ($slab == 1) ? 0.75 : 1.0;

                // 5. Update employee leave balances
                DB::table('employee_registration')
                    ->where('id', $empId)
                    ->update([
                        'annual_leave_balance' => DB::raw("annual_leave_balance + {$creditAmount}"),
                        'casual_leave_balance' => DB::raw("casual_leave_balance + {$creditAmount}"),
                        'total_annual_credited' => DB::raw("total_annual_credited + {$creditAmount}"),
                        'total_casual_credited' => DB::raw("total_casual_credited + {$creditAmount}"),
                        'last_credit_date' => $currentDate->format('Y-m-d')
                    ]);

                $this->info("✅ {$empName} (ID: {$empId}) - Credited {$creditAmount} leaves (Slab: {$slab})");
                Log::info("Employee {$empId}: Credited {$creditAmount} leaves (Slab: {$slab})");
                $credited++;

            } catch (\Exception $e) {
                $this->error("❌ Error processing {$empName} (ID: {$empId}): {$e->getMessage()}");
                Log::error("Employee {$empId}: Error - {$e->getMessage()}");
            }
        }

        $this->info("\n=== Summary ===");
        $this->info("Total Employees: {$totalEmployees}");
        $this->info("Credited: {$credited}");
        $this->info("Skipped: {$skipped}");
        $this->info("Monthly leave credit process completed!");

        return 0;
    }

    /**
     * Check if employee has long leave (7+ days) in the period (15th to 14th)
     */
    private function hasLongLeaveInPeriod($empId, $periodStart, $periodEnd)
    {
        $config = $this->getLeaveConfig(2); // client_id = 2
        $threshold = $config->long_leave_threshold;

        // Get all approved leaves that overlap with the period
        $leaves = DB::table('leave_apply')
            ->where('emp_id', $empId)
            ->where('leave_status', 1) // Approved only
            ->where(function ($query) use ($periodStart, $periodEnd) {
                $query->whereBetween('leave_start_date', [$periodStart, $periodEnd])
                    ->orWhereBetween('reporting_date', [$periodStart, $periodEnd])
                    ->orWhere(function ($q) use ($periodStart, $periodEnd) {
                        $q->where('leave_start_date', '<=', $periodStart)
                            ->where('reporting_date', '>=', $periodEnd);
                    });
            })
            ->get();

        $totalDays = 0;

        foreach ($leaves as $leave) {
            // Use modified values if available, otherwise original
            $fromDate = $leave->modify_from_date ?? $leave->leave_start_date;
            $toDate = $leave->modify_to_date ?? $leave->reporting_date;
            $days = $leave->modify_number_of_days ?? $leave->number_of_days;

            // Parse number_of_days (could be comma-separated like "1,0.5")
            if (strpos($days, ',') !== false) {
                $totalDays += array_sum(array_map('floatval', explode(',', $days)));
            } else {
                $totalDays += floatval($days);
            }
        }

        return $totalDays >= $threshold;
    }

    /**
     * Get leave configuration from database
     */
    private function getLeaveConfig($clientId)
    {
        $config = DB::table('leave_credit_config')
            ->where('client_id', $clientId)
            ->first();

        if (!$config) {
            return (object) [
                'year_completion_cutoff_day' => 15,
                'credit_day' => 15,
                'long_leave_threshold' => 7
            ];
        }

        return $config;
    }

   

    private function getEmployeeStatus($empId)
    {
        $clientId = 2;

        $employee = DB::table('employee_registration')
            ->leftJoin(
                'emp_resignation_update',
                'employee_registration.id',
                '=',
                'emp_resignation_update.register_id'
            )
            ->where('employee_registration.id', $empId)
            ->where('employee_registration.client_id', $clientId)
            ->where('employee_registration.status', 1)
            ->select(
                'employee_registration.date_of_join',
                'employee_registration.update_on_notice_status',
                'employee_registration.update_long_leave_status',
                'employee_registration.update_separation_status',
                'employee_registration.update_other_status',
                'emp_resignation_update.status as resignation_status',
                'emp_resignation_update.update_seperation_status'
            )
            ->first();

        if (!$employee)
            return null;

        $status = [
            'is_probation' => false,
            'is_notice_period' => false,
            'is_long_leave' => false
        ];

        // Check probation (first 30 days from DOJ)
        if ($employee->date_of_join) {
            $doj = Carbon::parse($employee->date_of_join);
            $probationEndDate = $doj->copy()->addDays(30);
            if (Carbon::now()->lt($probationEndDate)) {
                $status['is_probation'] = true;
            }
        }

        // Check notice period
        if (
            $employee->update_on_notice_status == 1 &&
            $employee->resignation_status == 1 &&
            $employee->update_seperation_status != 'Reject' &&
            $employee->update_separation_status == 0 &&
            $employee->update_other_status == 0 &&
            $employee->update_long_leave_status == 0
        ) {
            $status['is_notice_period'] = true;
        }

        // Check long leave status
        if (
            $employee->update_long_leave_status == 1 &&
            $employee->resignation_status == 1 &&
            $employee->update_seperation_status == 1 &&
            $employee->update_separation_status == 0 &&
            $employee->update_on_notice_status == 0 &&
            $employee->update_other_status == 0
        ) {
            $status['is_long_leave'] = true;
        }

        return $status;
    }

    /**
     * Get adjusted year slab based on completion date and cutoff day
     */
    private function getAdjustedYearSlab($doj, $currentDate, $clientId)
    {
        $config = $this->getLeaveConfig($clientId);
        $cutoffDay = $config->year_completion_cutoff_day;

        $dojDate = Carbon::parse($doj);
        $current = Carbon::parse($currentDate);

        $yearsDiff = $dojDate->diffInYears($current);

        // Check if we're in the anniversary month
        $anniversaryMonth = $dojDate->copy()->addYears($yearsDiff);

        if (
            $current->month == $anniversaryMonth->month &&
            $current->year == $anniversaryMonth->year
        ) {

            // If anniversary day is <= cutoff day, upgrade this month
            if ($anniversaryMonth->day <= $cutoffDay) {
                $yearsDiff++;
            }
        }

        // Return slab based on years
        if ($yearsDiff < 1)
            return 1; // 0-1 year: 0.75 leaves/month
        if ($yearsDiff < 2)
            return 2; // 1-2 years: 1 leave/month
        return 3; // 2+ years: 1 leave/month
    }

    /**
     * Reset all leave balances for financial year (April 15th)
     */
    private function resetFinancialYear($clientId)
    {
        $this->info('Resetting all leave balances for new financial year...');

        $result = DB::table('employee_registration')
            ->where('client_id', $clientId)
            ->where('status', 1)
            ->update([
                'annual_leave_balance' => 0,
                'casual_leave_balance' => 0,
                'compoff_leave_balance' => 0,
                'lossofpay_balance' => 0,
                'total_annual_credited' => 0,
                'total_casual_credited' => 0,
                'total_compoff_credited' => 0
            ]);

        $this->info("✅ Reset complete! {$result} employees' leave balances cleared.");
        Log::info("Financial Year Reset: {$result} employees' balances reset to 0");
    }





















    

    ////////////////////////////////// cron job
}
