<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Salle;
use App\Models\Reservation;

class AdminDashboardController extends Controller
{
    public function index()
{
    // Comptages généraux
    $userCount = User::count();
    $roomCount = Salle::count();
    $reservationsLast7DaysCount = Reservation::where('created_at', '>=', now()->subDays(7))->count();

    // Calcul taux d'occupation (exemple basé sur 14 créneaux par jour sur 7 jours)
    $totalSlots = $roomCount * 14 * 7; 
    $bookedSlots = Reservation::whereBetween('date_demande', [
        now()->startOfWeek(),
        now()->endOfWeek()
    ])->count();
    $occupancyRate = $totalSlots > 0 ? round(($bookedSlots / $totalSlots) * 100, 1) : 0;

    $historyCount = Reservation::count();

    // Dernières réservations (5)
    $reservations = Reservation::with('utilisateur')
        ->orderBy('date_demande', 'desc')
        ->limit(3)
        ->get();

    // Dates du mois courant (pour filtrer les réservations par salle)
    $startDate = now()->startOfMonth();
    $endDate = now()->endOfMonth();

    // Récupérer les salles avec le nombre de réservations confirmées dans le mois courant
    $salles = Salle::withCount(['reservations as reservations_count' => function ($query) use ($startDate, $endDate) {
        $query->whereBetween('date_demande', [$startDate, $endDate])
              ->where('statut', 'confirmée');  // ou 'confirmed' selon ta base
    }])->get();

    // Préparer les labels et données pour Chart.js
    $statsLabels = $salles->pluck('nom')->toArray();
    $statsData = $salles->pluck('reservations_count')->map(fn($c) => (int)$c)->toArray();

    return view('admin.dashboard', compact(
        'userCount',
        'roomCount',
        'reservationsLast7DaysCount',
        'occupancyRate',
        'historyCount',
        'reservations',
        'statsLabels',
        'statsData'
    ));
}



    public function historique()
    {
        $reservations = Reservation::with('utilisateur')
            ->orderBy('date_demande', 'desc')
            ->paginate(15);

        return view('admin.reservations.historique', compact('reservations'));
    }
}

