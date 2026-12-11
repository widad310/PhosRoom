<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Reservation;

class ReservationAnnulee extends Mailable
{
    use Queueable, SerializesModels;

    public $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function build()
    {
        return $this
            ->from($this->reservation->utilisateur->email, $this->reservation->utilisateur->nom . ' ' . $this->reservation->utilisateur->prenom)
            ->to('Laassibiwidad@gmail.com', 'Administrateur')
            ->subject('🚨 Annulation de réservation - ' . $this->reservation->salle->nom)
            ->markdown('emails.reservation.annulee');
    }
} 