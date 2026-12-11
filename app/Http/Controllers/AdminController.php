<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\salle;
use App\Models\notification;
use App\Models\historique;




class AdminController extends Controller
{
    public function dashboard()
    {
    
    return view('admin.dashboard', [
        'userCount' => User::count(),
        'roomCount' => Salle::count(),
        'recentUsers' => User::latest()->take(5)->get(),
        'recentRooms' => Salle::latest()->take(5)->get(),
    ]);
}

    }

