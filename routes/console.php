<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('send-mail', function () {

    Mail::raw('TES EMAIL BERHASIL', function ($message) {

        $message->to('syamsulaldybahri@gmail.com')
                ->subject('TEST MAILTRAP');
    });

    $this->info('EMAIL BERHASIL DIKIRIM');

})->purpose('Send test email');