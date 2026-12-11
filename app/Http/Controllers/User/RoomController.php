<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // Affichage du dashboard avec pagination, stats et filtres
    public function dashboard()
    {
        // Début de la requête
        $query = Salle::query();

        // Filtre par statut
        if (request()->filled('statut')) {
            $query->where('statut', request('statut'));
        } else {
            $query->where('statut', 'disponible');
        }

        // Filtre par capacité
        if (request()->filled('capacite')) {
            $capacite = request('capacite');
            if ($capacite == '30+') {
                $query->where('capacite', '>', 30);
            } else {
                $query->where('capacite', intval($capacite));
            }
        }

        

        // Récupération des salles filtrées
        

        return view('users.dashboard', compact('rooms', 'stats', 'capacites'));
    }

    // Formulaire d'édition d'une salle
    public function edit($id)
    {
        $room = Salle::findOrFail($id);
        return view('users.rooms.edit', compact('room'));
    }

    // Affichage des détails d'une salle
    public function show($id)
    {
        $room = Salle::with('equipments')->find($id);

        if (!$room) {
            abort(404, 'Salle non trouvée.');
        }

        return view('users.room.show', compact('room'));
    }
    public function index(Request $request)
    {
        // Optionnel : filtre par statut ou capacité depuis la requête GET
        $query = Salle::with('equipments');
    
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
    
        if ($request->filled('capacity')) {
            if ($request->capacity == '30+') {
                $query->where('capacite', '>=', 30);
            } else {
                $query->where('capacite', $request->capacity);
            }
        }
    
        $rooms = $query->paginate(9)->withQueryString();
    
        // Statistiques (exemple simple)
        $stats = [
            'total_rooms' => salle::count(),
            'available_rooms' => salle::where('statut', 'disponible')->count(),
            'maintenance_rooms' => salle::where('statut', 'maintenance')->count(),
        ];
    
        return view('users.room.index', compact('rooms', 'stats'));
    }
    
}
