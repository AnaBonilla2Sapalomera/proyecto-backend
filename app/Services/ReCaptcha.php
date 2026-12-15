<?php

/**
 * @author Ana Bonilla Vilà
 */

namespace App\Services;

class ReCaptcha implements CaptchaInterface
{
    private const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    public function getToken(): string
    {
        return $_POST['g-recaptcha-response'] ?? '';
    }

    public function verify(string $token): bool
    {
        if (empty($token)) {
            return false;
        }

        $ch = curl_init(self::VERIFY_URL);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'secret' => $GLOBALS['cfg']['captcha']['secret_key'],
                'response' => $token,
            ]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($response === false || $httpCode !== 200) {
            return false;
        }

        $result = json_decode($response, true);

        return $result['success'] ?? false;
    }
}
