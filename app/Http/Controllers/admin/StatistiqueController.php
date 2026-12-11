<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Salle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatistiqueController extends Controller
{
    public function index()
{
    // Statistiques de réservation par jour de la semaine
    $reservationsParJour = Reservation::select(
            DB::raw('DAYNAME(date_demande) as jour'),
            DB::raw('COUNT(*) as total')
        )
        ->groupBy(DB::raw('DAYNAME(date_demande)'))
        ->get()
        ->mapWithKeys(function ($item) {
            return [$item->jour => $item->total];
        });

    // Statistiques d'occupation par salle
    $occupations = Salle::withCount('reservations')->get()->map(function ($salle) {
        $occupationRate = min(100, ($salle->reservations_count * 10)); // tu peux améliorer cette logique plus tard
        return [
            'nom' => $salle->nom,
            'taux' => $occupationRate,
        ];
    });

    // Statistiques globales
    $totalReservations = Reservation::count();
    $totalUsers = DB::table('utilisateurs')->count(); // ou User::count() si tu as importé le modèle
    $avgOccupation = count($occupations) > 0
        ? round(collect($occupations)->avg('taux'))
        : 0;

    // Top utilisateurs avec le plus de réservations
    $topUsers = DB::table('utilisateurs')
    ->leftJoin('reservation', 'utilisateurs.id', '=', 'reservation.utilisateur_id')
    ->select('utilisateurs.nom', DB::raw('COUNT(reservation.id) as reservations_count'))
    ->groupBy('utilisateurs.id', 'utilisateurs.nom')
    ->orderByDesc('reservations_count')
    ->limit(5)
    ->get();


    return view('admin.statistiques.index', [
        'reservationsParJour' => $reservationsParJour,
        'occupations' => $occupations,
        'totalReservations' => $totalReservations,
        'totalUsers' => $totalUsers,
        'avgOccupation' => $avgOccupation,
        'topUsers' => $topUsers,
    ]);
}

}
