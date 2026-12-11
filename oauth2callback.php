<?php
require_once 'vendor/autoload.php';
session_start();

$client = new Google_Client();
$client->setAuthConfig('credential.json');
$client->setRedirectUri('http://localhost:8000/oauth2callback.php');
$client->addScope(Google_Service_Calendar::CALENDAR);

if (!isset($_GET['code'])) {
    $authUrl = $client->createAuthUrl();
    header('Location: ' . filter_var($authUrl, FILTER_SANITIZE_URL));
    exit();
} else {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

    if (isset($token['error'])) {
        echo "Erreur d'authentification : " . htmlspecialchars($token['error_description']);
        exit();
    }

    $_SESSION['access_token'] = $token;
    header('Location: index.php');
    exit();
}
