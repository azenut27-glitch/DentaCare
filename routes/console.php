<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('appointments:send-reminders')->dailyAt('08:00');