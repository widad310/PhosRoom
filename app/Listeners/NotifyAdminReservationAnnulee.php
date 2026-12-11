<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Events\ReservationAnnulee;
use App\Mail\ReservationAnnulee as ReservationAnnuleeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotifyAdminReservationAnnulee
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ReservationAnnulee $event): void
    {
        try {
            Log::info('Début du traitement de l\'annulation de réservation', [
                'reservation_id' => $event->reservation->id,
                'utilisateur' => $event->reservation->utilisateur->email,
                'salle' => $event->reservation->salle->nom
            ]);

            // Envoyer l'email à l'admin
            Mail::to('Laassibiwidad@gmail.com')
                ->send(new ReservationAnnuleeMail($event->reservation));
            
            // Logger le succès
            Log::info('Email d\'annulation envoyé avec succès à l\'admin', [
                'reservation_id' => $event->reservation->id,
                'admin_email' => 'Laassibiwidad@gmail.com'
            ]);
            
        } catch (\Exception $e) {
            // Logger l'erreur détaillée
            Log::error('Erreur lors de l\'envoi de l\'email d\'annulation', [
                'reservation_id' => $event->reservation->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Essayer d'envoyer un email simple en cas d'erreur
            try {
                Mail::raw('Une réservation a été annulée par ' . $event->reservation->utilisateur->email, function($message) use ($event) {
                    $message->to('Laassibiwidad@gmail.com')
                            ->subject('Annulation de réservation - ' . $event->reservation->salle->nom);
                });
                Log::info('Email simple envoyé en fallback');
            } catch (\Exception $fallbackError) {
                Log::error('Erreur même avec le fallback: ' . $fallbackError->getMessage());
            }
        }
    }
}
