<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PropositionConfirmeeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $proposition;
    public $freelancer;
    public $client;

    public function __construct($proposition, $freelancer, $client)
    {
        $this->proposition = $proposition;
        $this->freelancer = $freelancer;
        $this->client = $client;
    }

    public function build()
    {
        return $this->subject('Proposition Confirmée')
                    ->view('emails.proposition_confirmee');
    }
}
