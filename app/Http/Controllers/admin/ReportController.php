<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Rapport;
use App\Models\Reservation;
use App\Models\Salle;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Auth;
use PDF;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;


class ReportController extends Controller
{
    public function index()
    {
        $reports = Rapport::with('utilisateur')
            ->orderBy('date_generation', 'desc')
            ->paginate(10);
            
        return view('admin.reports.index', compact('reports'));
    }

    public function create()
    {
        return view('admin.reports.create');
    }

    public function generate(Request $request)
{
    $request->validate([
        'type' => 'required|in:mensuel,annuel,personnalise',
    ]);

    $type = $request->input('type');
    $dateDebut = null;
    $dateFin = null;

    switch ($type) {
        case 'mensuel':
            $request->validate([
                'mois' => 'required|date_format:Y-m',
            ]);
            $dateDebut = \Carbon\Carbon::createFromFormat('Y-m', $request->mois)->startOfMonth();
            $dateFin = \Carbon\Carbon::createFromFormat('Y-m', $request->mois)->endOfMonth();
            break;

        case 'annuel':
            $request->validate([
                'annee' => 'required|digits:4|integer|min:2000|max:2100',
            ]);
            $dateDebut = \Carbon\Carbon::createFromDate($request->annee, 1, 1)->startOfYear();
            $dateFin = \Carbon\Carbon::createFromDate($request->annee, 12, 31)->endOfYear();
            break;

        case 'personnalise':
            $request->validate([
                'date_debut' => 'required|date',
                'date_fin' => 'required|date|after_or_equal:date_debut',
            ]);
            $dateDebut = \Carbon\Carbon::parse($request->date_debut)->startOfDay();
            $dateFin = \Carbon\Carbon::parse($request->date_fin)->endOfDay();
            break;
    }

    // Récupération des réservations avec relations
    $reservations = Reservation::with(['salle', 'utilisateur', 'equipments'])
        ->whereBetween('date_demande', [$dateDebut, $dateFin])
        ->get();

    // Création du rapport
    $report = Rapport::create([
        'type' => $type,
        'date_debut_periode' => $dateDebut,
        'date_fin_periode' => $dateFin,
        'date_generation' => now(),
        'nb_reservations' => $reservations->count(),
        'utilisateurs_id' => Auth::id(),
    ]);

    // Statistiques des salles
    $topSalles = $reservations
        ->filter(fn($res) => $res->salle)
        ->groupBy('salle.nom')
        ->map(fn($items) => $items->count())
        ->sortDesc()
        ->take(5);

    // Statistiques des utilisateurs
    $topUtilisateurs = $reservations
        ->filter(fn($res) => $res->utilisateur)
        ->groupBy(fn($res) => $res->utilisateur->nom . ' ' . $res->utilisateur->prenom)
        ->map(fn($items) => $items->count())
        ->sortDesc()
        ->take(5);

    // Calcul du taux d'occupation
    $nombreDeJours = $dateDebut->diffInDays($dateFin) + 1;
    $heuresDisponiblesParJour = 8;
    $totalHeuresDisponibles = $nombreDeJours * $heuresDisponiblesParJour;

    $totalHeuresReservees = $reservations->sum('duree') ?? $reservations->count();
    $tauxOccupation = $totalHeuresDisponibles > 0
        ? ($totalHeuresReservees / $totalHeuresDisponibles) * 100
        : 0;

    // Moyenne par jour
    $moyenneReservationsParJour = $nombreDeJours > 0
        ? $reservations->count() / $nombreDeJours
        : 0;

    // Nouvelles statistiques détaillées
    $statistiques = $this->calculerStatistiquesDetaillees($reservations, $dateDebut, $dateFin);
    
    // Statistiques par statut
    $statutsReservations = $reservations->groupBy('statut')
        ->map(fn($items) => $items->count())
        ->sortDesc();

    // Statistiques par durée
    $dureesReservations = $reservations->groupBy('duree_type')
        ->map(fn($items) => $items->count())
        ->sortDesc();

    // Équipements les plus demandés
    $equipementsPopulaires = $this->getEquipementsPopulaires($reservations);

    // Réservations par jour de la semaine
    $reservationsParJour = $this->getReservationsParJour($reservations);

    // Génération PDF
    $pdf = PDF::loadView('admin.reports.pdf', compact(
        'report',
        'reservations',
        'topSalles',
        'topUtilisateurs',
        'tauxOccupation',
        'moyenneReservationsParJour',
        'statistiques',
        'statutsReservations',
        'dureesReservations',
        'equipementsPopulaires',
        'reservationsParJour'
    ));

    return $pdf->download("rapport_{$report->id}.pdf");
}

    private function calculerStatistiquesDetaillees($reservations, $dateDebut, $dateFin)
    {
        $totalReservations = $reservations->count();
        $reservationsConfirmees = $reservations->where('statut', 'confirmée')->count();
        $reservationsEnAttente = $reservations->where('statut', 'en attente')->count();
        $reservationsAnnulees = $reservations->where('statut', 'annulée')->count();
        
        $totalParticipants = $reservations->sum('nbr_participants');
        $moyenneParticipants = $totalReservations > 0 ? $totalParticipants / $totalReservations : 0;
        
        $totalDuree = $reservations->sum('duree');
        $moyenneDuree = $totalReservations > 0 ? $totalDuree / $totalReservations : 0;
        
        $reservationsAvecPause = $reservations->where('pause_dejeuner', true)->count() + 
                                $reservations->where('pause_the', true)->count();
        
        return [
            'total' => $totalReservations,
            'confirmees' => $reservationsConfirmees,
            'en_attente' => $reservationsEnAttente,
            'annulees' => $reservationsAnnulees,
            'taux_confirmation' => $totalReservations > 0 ? ($reservationsConfirmees / $totalReservations) * 100 : 0,
            'total_participants' => $totalParticipants,
            'moyenne_participants' => round($moyenneParticipants, 1),
            'total_duree' => $totalDuree,
            'moyenne_duree' => round($moyenneDuree, 1),
            'avec_pause' => $reservationsAvecPause,
            'periode_jours' => $dateDebut->diffInDays($dateFin) + 1
        ];
    }

    private function getEquipementsPopulaires($reservations)
    {
        $equipements = collect();
        
        foreach ($reservations as $reservation) {
            foreach ($reservation->equipments as $equipment) {
                $equipements->push([
                    'nom' => $equipment->nom,
                    'quantite' => $equipment->pivot->quantité ?? 1
                ]);
            }
        }
        
        return $equipements->groupBy('nom')
            ->map(function ($items) {
                return $items->sum('quantite');
            })
            ->sortDesc()
            ->take(10);
    }

    private function getReservationsParJour($reservations)
    {
        $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
        
        // Créer un tableau associatif avec tous les jours initialisés à 0
        $reservationsParJour = array_fill_keys($jours, 0);
        
        // Compter les réservations par jour
        foreach ($reservations as $reservation) {
            $jour = ucfirst(Carbon::parse($reservation->date_demande)->locale('fr')->dayName);
            if (isset($reservationsParJour[$jour])) {
                $reservationsParJour[$jour]++;
            }
        }
        
        return collect($reservationsParJour);
    }

    public function show($id)
    {
        $report = Rapport::with('utilisateur')->findOrFail($id);

        // Récupérer les réservations de la période du rapport
        $reservations = \App\Models\Reservation::with(['salle', 'utilisateur', 'equipments'])
            ->whereBetween('date_demande', [$report->date_debut_periode, $report->date_fin_periode])
            ->get();

        // Statistiques des salles
        $topSalles = $reservations
            ->filter(fn($res) => $res->salle)
            ->groupBy('salle.nom')
            ->map(fn($items) => $items->count())
            ->sortDesc()
            ->take(5);

        // Statistiques des utilisateurs
        $topUtilisateurs = $reservations
            ->filter(fn($res) => $res->utilisateur)
            ->groupBy(fn($res) => $res->utilisateur->nom . ' ' . $res->utilisateur->prenom)
            ->map(fn($items) => $items->count())
            ->sortDesc()
            ->take(5);

        // Calcul du taux d'occupation
        $nombreDeJours = $report->date_debut_periode->diffInDays($report->date_fin_periode) + 1;
        $heuresDisponiblesParJour = 8;
        $totalHeuresDisponibles = $nombreDeJours * $heuresDisponiblesParJour;
        $totalHeuresReservees = $reservations->sum('duree') ?? $reservations->count();
        $tauxOccupation = $totalHeuresDisponibles > 0
            ? ($totalHeuresReservees / $totalHeuresDisponibles) * 100
            : 0;
        $moyenneReservationsParJour = $nombreDeJours > 0
            ? $reservations->count() / $nombreDeJours
            : 0;

        // Statistiques détaillées
        $statistiques = $this->calculerStatistiquesDetaillees($reservations, $report->date_debut_periode, $report->date_fin_periode);
        $statutsReservations = $reservations->groupBy('statut')
            ->map(fn($items) => $items->count())
            ->sortDesc();
        $dureesReservations = $reservations->groupBy('duree_type')
            ->map(fn($items) => $items->count())
            ->sortDesc();
        $equipementsPopulaires = $this->getEquipementsPopulaires($reservations);
        $reservationsParJour = $this->getReservationsParJour($reservations);

        return view('admin.reports.show', compact(
            'report',
            'reservations',
            'topSalles',
            'topUtilisateurs',
            'tauxOccupation',
            'moyenneReservationsParJour',
            'statistiques',
            'statutsReservations',
            'dureesReservations',
            'equipementsPopulaires',
            'reservationsParJour'
        ));
    }

    public function success($id)
    {
        $report = Rapport::findOrFail($id);
        return view('admin.reports.dashboard', compact('report'));
    }
}
