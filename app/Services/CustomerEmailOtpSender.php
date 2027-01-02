<?php

namespace App\Services;

use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;

class CustomerEmailOtpSender
{
    public function send(string $email, string $code): void
    {
        Mail::raw("Your Vasuh Jewels verification code is {$code}. It expires in five minutes. If you did not request this code, you can ignore this email.", function (Message $message) use ($email): void {
            $message->to($email)->subject('Your Vasuh Jewels verification code');
        });
    }
}
