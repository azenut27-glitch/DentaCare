<?php

namespace App\Console\Commands;

use App\Http\Controllers\Admin\ClinicOperationsController;
use Illuminate\Console\Command;

class SendAppointmentReminders extends Command
{
    protected $signature = 'appointments:send-reminders';
    protected $description = 'Send automatic reminders 2 days and 1 day before booked appointments';

    public function handle(ClinicOperationsController $controller): int
    {
        $count = $controller->processUpcomingReminders([1, 2]);
        $this->info("Reminders processed: {$count}");
        return self::SUCCESS;
    }
}