<?php

namespace App\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class Recaptcha
{
    public static function enabled(): bool
    {
        return filled(config('services.recaptcha.site_key')) && filled(config('services.recaptcha.secret'));
    }

    public static function verify(?string $token, ?string $ip = null, ?string $hostname = null): bool
    {
        if (! self::enabled() || ! filled($token)) {
            return false;
        }

        try {
            $response = Http::asForm()
                ->connectTimeout(3)
                ->timeout(8)
                ->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => config('services.recaptcha.secret'),
                    'response' => $token,
                    'remoteip' => $ip,
                ]);
        } catch (ConnectionException) {
            return false;
        }

        if (! $response->successful() || $response->json('success') !== true) {
            return false;
        }

        $verifiedHost = $response->json('hostname');

        if (filled($hostname) && filled($verifiedHost) && strcasecmp((string) $verifiedHost, $hostname) !== 0) {
            return false;
        }

        return true;
    }
}
