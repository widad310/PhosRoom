<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Reservation;

class StatutReservationModifie extends Mailable
{
    use Queueable, SerializesModels;

    public $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function build()
    {
        $emailExpediteur = $this->reservation->formateur->email; // ou autre email récupéré en DB
    
        return $this
            ->from($emailExpediteur, config('app.name')) // ici l'expéditeur dynamique
            ->subject("Modification du statut de votre réservation")
            ->markdown('emails.reservation.statut_modifie');
    }
    
}
