<?php

namespace App\Mail;

use App\Models\Cicilan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class JatuhTempoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $cicilan;

    public function __construct(Cicilan $cicilan)
    {
        $this->cicilan = $cicilan;
    }

    public function build()
    {
        return $this->subject('Pemberitahuan Cicilan Jatuh Tempo')
                    ->view('emails.jatuh_tempo');
    }
}
