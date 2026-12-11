<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google\Client as GoogleClient;
use Google_Service_Calendar;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function redirectToGoogle()
    {
        $client = new GoogleClient();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));
        $client->addScope(Google_Service_Calendar::CALENDAR);

        $authUrl = $client->createAuthUrl();
        return redirect()->away($authUrl);
    }

    public function handleGoogleCallback(Request $request)
    {
        $client = new GoogleClient();
        $client->setClientId(config('services.google.client_id'));
        $client->setClientSecret(config('services.google.client_secret'));
        $client->setRedirectUri(config('services.google.redirect'));

        if ($request->has('code')) {
            $token = $client->fetchAccessTokenWithAuthCode($request->code);
            
            if (isset($token['error'])) {
                return redirect()->route('dashboard')->withErrors('Erreur lors de la connexion à Google.');
            }
            
            // Sauvegarder le token dans la base (exemple simplifié)
            $user = Auth::user();
            $user->google_token = json_encode($token);
            $user->save();

            // Rediriger vers dashboard avec succès
            return redirect()->route('dashboard')->with('success', 'Google Calendar synchronisé avec succès.');
        }

        return redirect()->route('dashboard')->withErrors('Erreur de callback Google.');
    }
}
