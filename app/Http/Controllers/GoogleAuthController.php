<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google_Client;
use Illuminate\Support\Facades\Auth;

class GoogleAuthController extends Controller
{
    public function redirectToGoogle()
    {
        $client = new Google_Client();
        $client->setAuthConfig(storage_path('app/google-calendar/credentials.json'));
        $client->addScope('https://www.googleapis.com/auth/calendar');
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        $client->setRedirectUri(route('google.callback'));
        $authUrl = $client->createAuthUrl();

        return redirect($authUrl);
    }

    public function handleGoogleCallback(Request $request)
    {
        $client = new Google_Client();
        $client->setAuthConfig(storage_path('app/google-calendar/credentials.json'));
        $client->addScope('https://www.googleapis.com/auth/calendar');
        $client->setRedirectUri(route('google.callback'));

        if ($request->has('code')) {
            $token = $client->fetchAccessTokenWithAuthCode($request->get('code'));
            if (isset($token['access_token'])) {
                $user = Auth::user();

                if (method_exists($user, 'formateur') && $user->formateur) {
                    $user->formateur->google_token = json_encode($token); // stocke tout le token
                    if (isset($token['refresh_token'])) {
                        $user->formateur->google_refresh_token = $token['refresh_token'];
                    }
                    $user->formateur->save();
                }

                return redirect('/')->with('success', 'Google Calendar connecté avec succès !');
            } else {
                return redirect('/')->with('error', 'Erreur lors de la connexion à Google.');
            }
        }

        return redirect('/')->with('error', 'Code Google manquant.');
    }
}
