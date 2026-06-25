<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Backend\Attendance;
use Carbon\Carbon;

class AutoCheckoutAttendance extends Command
{
    protected $signature = 'attendance:auto-checkout';
    protected $description = 'Automatically checkout users who forgot to checkout';

    public function handle()
    {
        $attendances = Attendance::whereDate('attendance_date', today())
            ->whereNull('check_out')
            ->get();

        foreach ($attendances as $attendance) {

            $checkIn = Carbon::parse($attendance->check_in);
            $checkOut = Carbon::today()->setTime(23, 59, 59);

            $workDuration = $checkIn->diff($checkOut)
                ->format('%h Hours %i Minutes');

            $attendance->update([
                'check_out' => '23:59:59',
                'work_duration' => $workDuration,
            ]);
        }

        $this->info('Auto checkout completed.');
    }
}
