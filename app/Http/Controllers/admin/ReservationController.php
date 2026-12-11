<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;

use Illuminate\Validation\Rule;
use App\Models\Notification;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Mail;
use App\Mail\StatutReservationModifie;

class ReservationController extends Controller
{
    public function index()
{
    $sevenDaysAgo = Carbon::now()->subDays(7);

    $reservations = Reservation::with('utilisateur', 'salle')
        ->where('created_at', '>=', $sevenDaysAgo)
        ->orderBy('created_at', 'desc')
        ->paginate(6);

    // 🔢 Compter les réservations basées sur la date_demande (non pas created_at)
    $reservationsLast7DaysCount = Reservation::where('date_demande', '>=', $sevenDaysAgo)->count();

    return view('admin.reservations.index', compact('reservations', 'reservationsLast7DaysCount'));
}
    public function updateStatus(Request $request, Reservation $reservation)
{
    $validated = $request->validate([
        'statut' => 'required|string|in:en_attente,confirmée,annulée',
    ]);

    $ancienStatut = $reservation->statut;
    $reservation->statut = $validated['statut'];
    $reservation->save();

    // Notification si le statut a changé
    if ($reservation->statut !== $ancienStatut) {
        // Créer une notification pour l'utilisateur
        Notification::create([
            'type' => 'reservation_statut_user',
            'message' => "Le statut de votre réservation #{$reservation->id} est passé de '{$ancienStatut}' à '{$reservation->statut}'.",
            'destinataire_id' => $reservation->utilisateur_id,
            'date_envoi' => now()->toDateString(),
        ]);

        // Notifier tous les admins
        Utilisateur::where('is_admin', 1)->get()->each(function ($admin) use ($reservation, $ancienStatut) {
            Notification::create([
                'type' => 'reservation_statut_admin',
                'message' => "La réservation #{$reservation->id} de {$reservation->utilisateur->nom} {$reservation->utilisateur->prenom} est passée de '{$ancienStatut}' à '{$reservation->statut}'.",
                'destinataire_id' => $admin->id,
                'date_envoi' => now()->toDateString(),
            ]);
        });

        // Email à l'utilisateur (déjà existant pour update())
        Mail::to($reservation->utilisateur->email)->send(new StatutReservationModifie($reservation));
    }

    return redirect()->route('admin.reservations.index')->with('success', 'Statut de la réservation mis à jour.');
}
public function show($id)
{
    $reservation = Reservation::with(['utilisateur', 'salle'])->findOrFail($id);
    return view('admin.reservations.show', compact('reservation'));
}
public function update(Request $request, $id)
{
    $reservation = Reservation::findOrFail($id);

    $ancienStatut = $reservation->statut;
    $reservation->fill($request->all());
    
    if ($reservation->statut !== $ancienStatut) {
        $statutModifie = true;
    } else {
        $statutModifie = false;
    }

    $reservation->save();

    // Si le statut a changé, on envoie un mail et on crée des notifications
    if ($statutModifie) {
        Mail::to($reservation->utilisateur->email)->send(new StatutReservationModifie($reservation));

        Notification::create([
            'type' => 'reservation_statut_user',
            'message' => "Le statut de votre réservation #{$reservation->id} est passé de '{$ancienStatut}' à '{$reservation->statut}'.",
            'destinataire_id' => $reservation->utilisateur_id,
            'date_envoi' => now()->toDateString(),
        ]);

        Utilisateur::where('is_admin', 1)->get()->each(function ($admin) use ($reservation, $ancienStatut) {
            Notification::create([
                'type' => 'reservation_statut_admin',
                'message' => "La réservation #{$reservation->id} de {$reservation->utilisateur->nom} {$reservation->utilisateur->prenom} est passée de '{$ancienStatut}' à '{$reservation->statut}'.",
                'destinataire_id' => $admin->id,
                'date_envoi' => now()->toDateString(),
            ]);
        });
    }

    // Redirection ou autre réponse
    return redirect()->route('reservations.index')->with('success', 'Réservation mise à jour');
}

public function updateStatut(Request $request, Reservation $reservation)
{
    $request->validate([
        'statut' => ['required', Rule::in(['en attente', 'confirmée', 'annulée'])],
    ]);

    $ancienStatut = $reservation->statut;
    $reservation->statut = $request->statut;
    $reservation->save();

    if ($reservation->statut !== $ancienStatut) {
        Notification::create([
            'type' => 'reservation_statut_user',
            'message' => "Le statut de votre réservation #{$reservation->id} est passé de '{$ancienStatut}' à '{$reservation->statut}'.",
            'destinataire_id' => $reservation->utilisateur_id,
            'date_envoi' => now()->toDateString(),
        ]);

        Utilisateur::where('is_admin', 1)->get()->each(function ($admin) use ($reservation, $ancienStatut) {
            Notification::create([
                'type' => 'reservation_statut_admin',
                'message' => "La réservation #{$reservation->id} de {$reservation->utilisateur->nom} {$reservation->utilisateur->prenom} est passée de '{$ancienStatut}' à '{$reservation->statut}'.",
                'destinataire_id' => $admin->id,
                'date_envoi' => now()->toDateString(),
            ]);
        });

        Mail::to($reservation->utilisateur->email)->send(new StatutReservationModifie($reservation));
    }

    return redirect()->back()->with('success', 'Le statut de la réservation a été mis à jour.');
}

}
