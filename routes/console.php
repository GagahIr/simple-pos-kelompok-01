<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// hapus idempotency key yang lebih dari 24 jam (lihat IdempotencyKey::prunable)
Schedule::command('model:prune')->daily();
