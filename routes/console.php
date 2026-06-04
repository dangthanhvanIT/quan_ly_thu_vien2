<?php

use Illuminate\Support\Facades\Schedule;

// Mỗi ngày lúc 8 giờ sáng tự động tính phạt
Schedule::command('library:check-overdue')->dailyAt('08:00');

// Mỗi ngày lúc 8 giờ sáng gửi email nhắc nhở
Schedule::command('library:send-due-soon')->dailyAt('08:00');
