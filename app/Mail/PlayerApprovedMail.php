<?php

namespace App\Mail;

use App\Models\PlayerRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PlayerApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $registration;
    public $password;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(PlayerRegistration $registration, $password)
    {
        $this->registration = $registration;
        $this->password = $password;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Pendaftaran FUTSAL PRO Disetujui')
                    ->view('emails.player_approved');
    }
}
