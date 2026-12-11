<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Utilisateur;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserContactController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $admin = Utilisateur::where('is_admin', 1)->first();
        
        if (!$admin) {
            return back()->with('error', 'Aucun administrateur trouvé dans le système.');
        }
        
        $messages = ContactMessage::where(function($q) use ($userId, $admin) {
                $q->where('sender_id', $userId)->where('recipient_id', $admin->id);
            })->orWhere(function($q) use ($userId, $admin) {
                $q->where('sender_id', $admin->id)->where('recipient_id', $userId);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        return view('users.contact.index', compact('messages', 'admin'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $admin = Utilisateur::where('is_admin', 1)->first();
        
        if (!$admin) {
            return back()->with('error', 'Aucun administrateur trouvé dans le système.');
        }

        // Créer le message
        $contactMessage = ContactMessage::create([
            'sender_id' => Auth::id(),
            'recipient_id' => $admin->id,
            'message' => $request->message,
        ]);

        // Créer une notification pour l'admin
        Notification::create([
            'type' => 'nouveau_message_admin',
            'message' => 'Nouveau message de ' . Auth::user()->nom . ' ' . Auth::user()->prenom . ': ' . substr($request->message, 0, 50) . '...',
            'destinataire_id' => $admin->id,
            'date_envoi' => now()->toDateString(),
        ]);

        return back()->with('success', 'Message envoyé à l\'administrateur.');
    }
} 