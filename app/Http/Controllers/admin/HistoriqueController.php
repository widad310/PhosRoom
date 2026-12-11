<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class HistoriqueController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['utilisateur', 'salle'])
            ->orderBy('date_demande', 'desc');

        // Filtre par utilisateur
        if ($request->filled('user_filter')) {
            $query->whereHas('utilisateur', function($q) use ($request) {
                $q->where('nom', 'LIKE', '%'.$request->user_filter.'%')
                  ->orWhere('prenom', 'LIKE', '%'.$request->user_filter.'%')
                  ->orWhere('email', 'LIKE', '%'.$request->user_filter.'%');
            });
        }

        // Filtre par salle
        if ($request->filled('salle_filter')) {
            $query->whereHas('salle', function($q) use ($request) {
                $q->where('nom', 'LIKE', '%'.$request->salle_filter.'%');
            });
        }

        $reservations = $query->paginate(10)
            ->appends($request->query());

        return view('admin.historique.index', compact('reservations'));
    }
}