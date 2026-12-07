<?php

namespace App\Actions\Emails;

use App\Mail\ConfirmationUserEmail;
use App\Models\BusinessCard;
use Illuminate\Support\Facades\Mail;

class SendConfirmationUserAction
{
    public function execute(string $email, BusinessCard $businessCard)
    {
        Mail::to($email)->send(new ConfirmationUserEmail($businessCard));

    }
}
