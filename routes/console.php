<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\RefreshToken;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment("In times of peace, the warlike man attacks himself. - Nietzsche");
})->purpose('Display an inspiring quote');

Schedule::daily()->call(function () {
    // Sirf Expired tokens delete - 30 din guzar gaye
    RefreshToken::where('expires_at', '<', now())->delete();
})->name('prune-refresh-tokens');