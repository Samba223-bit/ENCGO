<?php

namespace App\Mail;

use App\Models\Demande;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DemandeTraitee extends Mailable
{
    use Queueable, SerializesModels;

    public $demande;

    public function __construct(Demande $demande)
    {
        $this->demande = $demande;
    }

    public function build()
    {
        $statutText = $this->demande->statut === 'acceptee' ? 'Acceptée' : 'Rejetée';
        return $this->subject('Suivi de votre Demande - #' . $this->demande->id . ' [' . $statutText . ']')
                    ->view('emails.demande_traitee');
    }
}
