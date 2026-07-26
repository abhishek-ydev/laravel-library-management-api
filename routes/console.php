<?php

use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Console Routes & Scheduled Tasks
|--------------------------------------------------------------------------
|
| Register Artisan commands and scheduled tasks here.
|
*/

// Run the overdue borrow checker daily at midnight
Schedule::command('borrows:mark-overdue')->daily();
