<?php

namespace App\Services;

use Google\Client;
use Google\Service\Calendar;

class GoogleCalendarService
{
    public static function getClientForUser($userId)
    {
        $client = new Client();
        $client->setAuthConfig(storage_path('app/google_credentials.json'));
        $client->addScope(Calendar::CALENDAR);
        $client->setAccessType('offline');

        $tokenPath = storage_path("app/google/token_user_{$userId}.json");

        if (!file_exists($tokenPath)) {
            return null; // usuario NO autorizado
        }

        $accessToken = json_decode(file_get_contents($tokenPath), true);
        $client->setAccessToken($accessToken);

        // refrescar token si expira
        if ($client->isAccessTokenExpired()) {
            $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
            file_put_contents($tokenPath, json_encode($client->getAccessToken()));
        }

        return $client;
    }
}
