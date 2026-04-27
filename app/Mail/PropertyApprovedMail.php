<?php

namespace App\Mail;

use App\Models\Property;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PropertyApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Property $property;

    public function __construct(Property $property)
    {
        $this->property = $property;
    }

    public function build(): self
    {
        return $this->subject('Properti Anda Disetujui')
            ->view('emails.property_approved');
    }
}
