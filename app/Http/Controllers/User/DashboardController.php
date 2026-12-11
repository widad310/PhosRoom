<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Salle;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use App\Models\Feedback;  // <-- Ajoute ceci !


class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $validStatuses = ['disponible', 'reserve', 'en_maintenance'];

        $query = Salle::query();

        if ($request->filled('statut') && in_array($request->statut, $validStatuses)) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('capacity')) {
            $capacity = $request->capacity;

            if ($capacity === '30+') {
                $query->where('capacite', '>', 30);
            } else {
                $query->where('capacite', '=', (int)$capacity);
            }
        }

        $rooms = $query->paginate(6);

        $maintenanceRooms = Salle::where('statut', 'en_maintenance')->count();

        $stats = [
            'total_rooms'       => Salle::count(),
            'available_rooms'   => Salle::where('statut', 'disponible')->count(),
            'reserved_rooms'    => Salle::where('statut', 'réservée')->count(),
            'maintenance_rooms' => $maintenanceRooms,
            'user_reservations' => Reservation::where('utilisateur_id', $user->id)
                                              ->where('date_demande', '>=', now())
                                              ->count(),
        ];

        $upcomingReservations = Reservation::with('salle')
            ->where('utilisateur_id', $user->id)
            ->where('date_demande', '>=', now())
            ->orderBy('date_demande', 'asc')
            ->limit(5)
            ->get();
            $latestFeedbacks = Feedback::latest()->take(3)->get();


        return view('users.dashboard', [
            'rooms' => $rooms,
            'stats' => $stats,
            'upcomingReservations' => $upcomingReservations, 
            'latestFeedbacks' => $latestFeedbacks,
        ]);
    }
}
