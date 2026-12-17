<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\ConnectionException;
use RuntimeException;

class UwaziiSmsService
{
    /**
     * Get Uwazii API base URL.
     */
    private function baseUrl(): string
    {
        $baseUrl = config('services.uwazii.base_url');

        if (empty($baseUrl)) {
            throw new RuntimeException(
                'Uwazii base URL is not configured.'
            );
        }

        return rtrim($baseUrl, '/');
    }

    /**
     * Create a reusable HTTP request configuration.
     */
    private function httpClient()
    {
        return Http::acceptJson()
            ->asJson()
            ->connectTimeout(15)
            ->timeout(45);
    }

    /**
     * Authenticate and obtain an access token.
     */
    private function getAccessToken(): string
    {
        $username = config('services.uwazii.username');
        $password = config('services.uwazii.password');

        if (empty($username) || empty($password)) {
            throw new RuntimeException(
                'Uwazii credentials are not configured.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | STEP 1: AUTHORIZATION
        |--------------------------------------------------------------------------
        */

        try {

            $authorization = $this->httpClient()
                ->retry(2, 1000)
                ->post($this->baseUrl() . '/authorize', [
                    'username' => $username,
                    'password' => $password,
                ]);

        } catch (ConnectionException $e) {

            Log::error('Uwazii authorization connection failure', [
                'endpoint' => $this->baseUrl() . '/authorize',
                'error' => $e->getMessage(),
            ]);

            throw new RuntimeException(
                'Unable to connect to Uwazii authorization service.',
                0,
                $e
            );
        }

        Log::info('Uwazii authorization response', [
            'http_status' => $authorization->status(),
        ]);

        if (!$authorization->successful()) {

            Log::error('Uwazii authorization failed', [
                'http_status' => $authorization->status(),
                'response' => $authorization->body(),
            ]);

            throw new RuntimeException(
                'Uwazii authorization failed: ' .
                $authorization->body()
            );
        }

        $authorizationCode = data_get(
            $authorization->json(),
            'data.authorization_code'
        );

        if (empty($authorizationCode)) {
            throw new RuntimeException(
                'Uwazii did not return an authorization code.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | STEP 2: GENERATE ACCESS TOKEN
        |--------------------------------------------------------------------------
        */

        try {

            $tokenResponse = $this->httpClient()
                ->retry(2, 1000)
                ->post($this->baseUrl() . '/accesstoken', [
                    'authorization_code' => $authorizationCode,
                ]);

        } catch (ConnectionException $e) {

            Log::error('Uwazii token connection failure', [
                'endpoint' => $this->baseUrl() . '/accesstoken',
                'error' => $e->getMessage(),
            ]);

            throw new RuntimeException(
                'Unable to connect to Uwazii token service.',
                0,
                $e
            );
        }

        Log::info('Uwazii token response', [
            'http_status' => $tokenResponse->status(),
        ]);

        if (!$tokenResponse->successful()) {

            Log::error('Uwazii token generation failed', [
                'http_status' => $tokenResponse->status(),
                'response' => $tokenResponse->body(),
            ]);

            throw new RuntimeException(
                'Uwazii token generation failed: ' .
                $tokenResponse->body()
            );
        }

        $accessToken = data_get(
            $tokenResponse->json(),
            'data.access_token'
        );

        if (empty($accessToken)) {
            throw new RuntimeException(
                'Uwazii did not return an access token.'
            );
        }

        return $accessToken;
    }

    /**
     * Normalize and validate Kenyan phone numbers.
     */
    private function normalizePhoneNumber(string $number): string
    {
        $number = preg_replace('/[\s\-()]+/', '', trim($number));

        if (str_starts_with($number, '+254')) {
            $number = substr($number, 1);

        } elseif (str_starts_with($number, '0')) {
            $number = '254' . substr($number, 1);

        } elseif (preg_match('/^[71]/', $number)) {
            $number = '254' . $number;
        }

        if (!preg_match('/^254[17]\d{8}$/', $number)) {
            throw new RuntimeException(
                'Invalid Kenyan phone number: ' . $number
            );
        }

        return $number;
    }

    /**
     * Send SMS through Uwazii.
     */
    public function sendSms(string $number, string $message): array
    {
        if (empty(trim($message))) {
            throw new RuntimeException(
                'SMS message cannot be empty.'
            );
        }

        // Normalize phone number.
        $number = $this->normalizePhoneNumber($number);

        // Obtain access token.
        $token = $this->getAccessToken();

        /*
        |--------------------------------------------------------------------------
        | STEP 3: SEND SMS
        |--------------------------------------------------------------------------
        */

        $payload = [
            [
                'number' => [$number],
                'senderID' => 'APRILPROP',
                'text' => $message,
                'type' => 'sms',
            ]
        ];

        try {

            $response = $this->httpClient()
                ->withHeaders([
                    'X-Access-Token' => $token,
                ])
                ->post($this->baseUrl() . '/send', $payload);

        } catch (ConnectionException $e) {

            Log::error('Uwazii SMS connection failure', [
                'endpoint' => $this->baseUrl() . '/send',
                'number' => $number,
                'error' => $e->getMessage(),
            ]);

            throw new RuntimeException(
                'Unable to connect to Uwazii SMS sending service.',
                0,
                $e
            );
        }

        // Log API response.
        Log::info('Uwazii SMS response', [
            'http_status' => $response->status(),
            'number' => $number,
            'response' => $response->json(),
        ]);

        if (!$response->successful()) {

            Log::error('Uwazii SMS request failed', [
                'http_status' => $response->status(),
                'number' => $number,
                'response' => $response->body(),
            ]);

            throw new RuntimeException(
                'Uwazii SMS request failed: ' .
                $response->body()
            );
        }

        $result = $response->json() ?? [];

        if (
            isset($result['status']) &&
            $result['status'] === false
        ) {
            Log::error('Uwazii rejected SMS', [
                'number' => $number,
                'errors' => $result['errors'] ?? 'Unknown error',
            ]);

            throw new RuntimeException(
                'Uwazii rejected SMS: ' .
                (is_array($result['errors'] ?? null)
                    ? json_encode($result['errors'])
                    : ($result['errors'] ?? 'Unknown sending error'))
            );
        }

        return $result;
    }
}
