<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Utilisateur;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminInboxController extends Controller
{
    public function index()
    {
        $admin = Auth::user();
        $messages = ContactMessage::where('recipient_id', $admin->id)
            ->with('sender')
            ->orderBy('created_at', 'desc')
            ->get();

        // Marquer toutes les notifications admin comme lues
        Notification::where('destinataire_id', $admin->id)
            ->where('type', 'like', '%admin%')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('admin.inbox.index', compact('messages'));
    }

    public function show($id)
    {
        $message = ContactMessage::with('sender')->findOrFail($id);
        
        // Marquer comme lu
        if (!$message->read_at) {
            $message->update(['read_at' => now()]);
        }

        return view('admin.inbox.show', compact('message'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $originalMessage = ContactMessage::findOrFail($id);
        $admin = Auth::user();

        // Créer la réponse
        ContactMessage::create([
            'sender_id' => $admin->id,
            'recipient_id' => $originalMessage->sender_id,
            'message' => $request->message,
        ]);

        // Créer une notification pour l'utilisateur
        Notification::create([
            'type' => 'reponse_admin_user',
            'message' => 'L\'administrateur a répondu à votre message.',
            'destinataire_id' => $originalMessage->sender_id,
            'date_envoi' => now()->toDateString(),
        ]);

        return back()->with('success', 'Réponse envoyée avec succès.');
    }
} 