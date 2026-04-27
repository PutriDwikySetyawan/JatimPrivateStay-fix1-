<?php

namespace App\Mail;

use App\Models\OwnerRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OwnerRegistrationApproved extends Mailable
{
    use Queueable, SerializesModels;

    public OwnerRegistration $owner;

    public function __construct(OwnerRegistration $owner)
    {
        $this->owner = $owner;
    }

    public function build(): self
    {
        return $this->subject('Pendaftaran Owner Disetujui - JatimPrivateStay')
            ->view('emails.owner_approved');
    }
}
