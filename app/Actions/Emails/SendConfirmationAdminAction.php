<?php

namespace App\Actions\Emails;

use App\Mail\ConfirmationAdminEmail;
use App\Models\BusinessCard;
use Illuminate\Support\Facades\Mail;

class SendConfirmationAdminAction
{
    public function execute(string $email, BusinessCard $businessCard)
    {
        Mail::to($email)->send(new ConfirmationAdminEmail($businessCard));

    }
}
