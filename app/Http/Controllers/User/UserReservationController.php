<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Salle;
use App\Models\Reservation;
use App\Models\Equipment;
use App\Services\EquipmentStockService;
use App\Rules\RoomAvailabilityRule;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Events\ReservationAnnulee;
use App\Models\Notification;
use App\Models\Utilisateur;

class UserReservationController extends Controller
{
    public function create($roomId)
    {
        $room = Salle::with('equipments')->findOrFail($roomId);
        $equipments = \App\Models\Equipment::all();
        return view('users.reservations.create', compact('room', 'equipments'));
    }

    public function store(Request $request)
    {
        // Récupérer la salle pour la validation max participants
        $salle = Salle::findOrFail($request->salle_id);

        // Règles de validation de base
        $rules = [
            'salle_id' => 'required|exists:salles,id',
            'nom' => 'required|string|max:255',
            'date_demande' => [
                'required',
                'date',
                'after_or_equal:today',
                new RoomAvailabilityRule($request->salle_id)
            ],
            'motif' => 'required|string|max:255',
            'duree_type' => 'required|string|max:50',
            'equipments' => 'nullable|array',
            'equipments.*' => 'exists:equipments,id',
            'equipment_quantities' => 'nullable|array',
            'equipment_quantities.*' => 'integer|min:1',
            'nbr_participants' => 'required|integer|min:1|max:' . $salle->capacite,
        ];

    // Validation conditionnelle selon duree_type
    if ($request->duree_type === 'semi journée') {
        $rules['demi_journee_choix'] = 'required|string|in:matin,apres-midi';
    } elseif ($request->duree_type === 'plus') {
        $rules['duree'] = 'required|integer|min:4';
    } else {
        $rules['duree'] = 'nullable|integer';
    }

        $validated = $request->validate($rules);

        // Validation du stock des équipements
        $stockService = new EquipmentStockService();
        $equipmentQuantities = [];
        
        if ($request->has('equipments')) {
            foreach ($request->equipments as $equipmentId) {
                $quantity = $request->input("equipment_quantities.{$equipmentId}", 1);
                $equipmentQuantities[$equipmentId] = $quantity;
            }
            
            // Vérifier la disponibilité des équipements
            $availabilityCheck = $stockService->checkMultipleEquipmentAvailability(
                $equipmentQuantities, 
                $validated['date_demande']
            );
            
            if (!$availabilityCheck['all_available']) {
                return back()
                    ->withInput()
                    ->withErrors(['equipments' => 'Stock insuffisant pour certains équipements: ' . implode(', ', $availabilityCheck['messages'])]);
            }
        }

        // Calcul durée numérique
        $duree = null;
        if ($validated['duree_type'] === 'plus') {
            $duree = $validated['duree'];
        } else {
            switch ($validated['duree_type']) {
                case 'semi journée':
                    $duree = 0.5;
                    break;
                case 'journée complète':
                    $duree = 1;
                    break;
                case '2 jours':
                    $duree = 2;
                    break;
                case '3 jours':
                    $duree = 3;
                    break;
            }
        }

        // Créer la réservation
        $reservation = Reservation::create([
            'utilisateur_id' => Auth::id(),
            'nom' => $validated['nom'],
            'salle_id' => $validated['salle_id'],
            'date_demande' => $validated['date_demande'],
            'motif' => $validated['motif'],
            'duree_type' => $validated['duree_type'],
            'duree' => $duree,
            'demi_journee_choix' => $validated['demi_journee_choix'] ?? null,
            'pause_dejeuner' => $request->has('pause_dejeuner'),
            'pause_the' => $request->has('pause_the'),
            'statut' => 'en attente',
            'equipements' => $request->has('equipments') ? implode(', ', \App\Models\Equipment::whereIn('id', $request->equipments)->pluck('nom')->toArray()) : null,
            'nbr_participants' => $validated['nbr_participants'],
        ]);

        // Créer des notifications: user + admins
        Notification::create([
            'type' => 'reservation_nouvelle_user',
            'message' => "Votre réservation #{$reservation->id} a été créée et est en attente de confirmation.",
            'destinataire_id' => $reservation->utilisateur_id,
            'date_envoi' => now()->toDateString(),
        ]);

        Utilisateur::where('is_admin', 1)->get()->each(function ($admin) use ($reservation) {
            Notification::create([
                'type' => 'reservation_nouvelle_admin',
                'message' => "Nouvelle réservation #{$reservation->id} par {$reservation->utilisateur->nom} {$reservation->utilisateur->prenom} pour la salle {$reservation->salle->nom} le {$reservation->date_demande}.",
                'destinataire_id' => $admin->id,
                'date_envoi' => now()->toDateString(),
            ]);
        });

        // Associations d'équipements avec quantités
        if (!empty($equipmentQuantities)) {
            $reservation->equipments()->sync([]);
            foreach ($equipmentQuantities as $equipmentId => $quantity) {
                $reservation->equipments()->attach($equipmentId, ['quantité' => $quantity]);
            }
        }

        return redirect()->route('users.reservations.index')->with('success', 'Réservation créée avec succès.');
    }


    public function dashboard()
    {
        $reservations = Reservation::where('utilisateur_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('users.dashboard', compact('reservations'));
    }

    public function index()
    {
        $userId = Auth::id();
        $today = Carbon::today()->toDateString();

        $reservationsFutures = Reservation::with('salle')
            ->where('utilisateur_id', $userId)
            ->whereDate('date_demande', '>=', $today)
            ->orderBy('date_demande', 'desc')
            ->get();

        $reservationsPassees = Reservation::with('salle')
            ->where('utilisateur_id', $userId)
            ->whereDate('date_demande', '<', $today)
            ->orderBy('date_demande', 'desc')
            ->get();

        return view('users.reservations.index', compact('reservationsFutures', 'reservationsPassees'));
    }

    // Affiche les détails d'une réservation
    public function show($id)
    {
        $reservation = Reservation::with('salle')->findOrFail($id);

        if ($reservation->utilisateur_id !== Auth::id()) {
            abort(403, 'Accès interdit.');
        }

        return view('users.reservations.show', compact('reservation'));
    }

    public function confirmer(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);

        if ($reservation->utilisateur_id !== Auth::id()) {
            abort(403, 'Accès interdit.');
        }

        $reservation->statut = 'confirmée';
        $reservation->save();

        // Gestion Google Calendar, etc. (comme tu avais déjà)

        return redirect()->route('user.reservations.index')->with('success', 'Réservation confirmée et ajoutée au calendrier.');
    }

    public function annuler($id)
    {
        $reservation = Reservation::findOrFail($id);

        if ($reservation->utilisateur_id !== Auth::id()) {
            abort(403, 'Accès interdit.');
        }

        if (!in_array(strtolower($reservation->statut), ['confirmée', 'en attente'])) {
            return back()->with('error', 'Impossible d\'annuler cette réservation.');
        }

        // Logger avant l'annulation
        \Log::info('Tentative d\'annulation de réservation', [
            'reservation_id' => $reservation->id,
            'utilisateur_id' => Auth::id(),
            'statut_actuel' => $reservation->statut
        ]);

        $reservation->statut = 'annulée';
        $reservation->save();

        // Logger après la sauvegarde
        \Log::info('Réservation annulée avec succès', [
            'reservation_id' => $reservation->id,
            'nouveau_statut' => $reservation->statut
        ]);

        // Créer des notifications pour l'annulation
        Notification::create([
            'type' => 'reservation_annulee_user',
            'message' => "Vous avez annulé la réservation #{$reservation->id}.",
            'destinataire_id' => $reservation->utilisateur_id,
            'date_envoi' => now()->toDateString(),
        ]);

        Utilisateur::where('is_admin', 1)->get()->each(function ($admin) use ($reservation) {
            Notification::create([
                'type' => 'reservation_annulee_admin',
                'message' => "La réservation #{$reservation->id} a été annulée par {$reservation->utilisateur->nom} {$reservation->utilisateur->prenom}.",
                'destinataire_id' => $admin->id,
                'date_envoi' => now()->toDateString(),
            ]);
        });

        // Déclencher l'événement pour notifier l'admin (email)
        try {
            event(new ReservationAnnulee($reservation));
            \Log::info('Événement ReservationAnnulee déclenché avec succès');
        } catch (\Exception $e) {
            \Log::error('Erreur lors du déclenchement de l\'événement', [
                'error' => $e->getMessage(),
                'reservation_id' => $reservation->id
            ]);
            
            // Méthode alternative : envoyer l'email directement
            try {
                \Mail::to('Laassibiwidad@gmail.com')->send(new \App\Mail\ReservationAnnulee($reservation));
                \Log::info('Email envoyé directement (méthode alternative)');
            } catch (\Exception $emailError) {
                \Log::error('Erreur lors de l\'envoi direct de l\'email', [
                    'error' => $emailError->getMessage()
                ]);
            }
        }

        return back()->with('success', 'Votre réservation a été annulée. L\'administrateur a été notifié.');
    }
}
