<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('currency:sync')->dailyAt('12:00');
