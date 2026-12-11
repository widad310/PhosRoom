<?php
require_once 'vendor/autoload.php';
session_start();

$client = new Google_Client();
$client->setAuthConfig('credentials.json');              // Mets ici le chemin vers ton fichier credentials.json
$client->setRedirectUri('http://localhost:8000/oauth2callback.php');  // Doit être identique à la console Google
$client->addScope(Google_Service_Calendar::CALENDAR);

if (isset($_SESSION['access_token']) && $_SESSION['access_token']) {
    $client->setAccessToken($_SESSION['access_token']);

    if ($client->isAccessTokenExpired()) {
        $refreshToken = $client->getRefreshToken();
        if ($refreshToken) {
            $client->fetchAccessTokenWithRefreshToken($refreshToken);
            $_SESSION['access_token'] = $client->getAccessToken();
        } else {
            // Token expiré et pas de refresh token -> déconnecter
            unset($_SESSION['access_token']);
            header('Location: ' . filter_var($client->createAuthUrl(), FILTER_SANITIZE_URL));
            exit();
        }
    }

    $service = new Google_Service_Calendar($client);

    // Créer un événement de test
    $event = new Google_Service_Calendar_Event([
        'summary' => 'Réservation confirmée',
        'start' => [
            'dateTime' => '2025-07-15T09:00:00+02:00',
            'timeZone' => 'Europe/Paris',
        ],
        'end' => [
            'dateTime' => '2025-07-15T11:00:00+02:00',
            'timeZone' => 'Europe/Paris',
        ],
    ]);

    $calendarId = 'primary'; // calendrier principal
    $event = $service->events->insert($calendarId, $event);

    echo "Événement créé : <a href='" . $event->htmlLink . "' target='_blank'>" . $event->htmlLink . "</a>";
    echo "<br><a href='logout.php'>Déconnexion</a>";
} else {
    // Pas connecté, afficher le lien de connexion
    $authUrl = $client->createAuthUrl();
    echo "<a href='$authUrl'>Se connecter avec Google</a>";
}
