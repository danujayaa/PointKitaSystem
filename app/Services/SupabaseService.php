<?php
namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;

class SupabaseService
{
    private Client $http;

    public function __construct()
    {
        $this->http = new Client([
            'base_uri' => config('supabase.url'),
            'headers'  => [
                'apikey'       => config('supabase.anon_key'),
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    // ── REGISTER ────────────────────────────────────────────
    public function register(string $email, string $password, string $name): array
    {
        try {
            $response = $this->http->post('/auth/v1/signup', [
                'json' => [
                    'email'    => $email,
                    'password' => $password,
                    'data'     => ['full_name' => $name],
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            // Cek apakah email sudah terdaftar (Supabase tetap return 200)
            if (empty($data['access_token']) && empty($data['user']['id'])) {
                return [
                    'success' => false,
                    'message' => 'Pendaftaran gagal. Email mungkin sudah digunakan.',
                ];
            }

            return [
                'success'       => true,
                'user_id'       => $data['user']['id'],
                'access_token'  => $data['access_token']  ?? null,
                'refresh_token' => $data['refresh_token'] ?? null,
            ];

        } catch (ClientException $e) {
            $body = json_decode($e->getResponse()->getBody()->getContents(), true);

            $message = match (true) {
                str_contains($body['msg'] ?? '', 'already registered') => 'Email sudah terdaftar.',
                str_contains($body['msg'] ?? '', 'invalid')            => 'Email atau password tidak valid.',
                default => $body['msg'] ?? $body['message'] ?? 'Pendaftaran gagal.',
            };

            return ['success' => false, 'message' => $message];
        }
    }

    // ── LOGIN ────────────────────────────────────────────────
    public function login(string $email, string $password): array
    {
        try {
            $response = $this->http->post('/auth/v1/token?grant_type=password', [
                'json' => [
                    'email'    => $email,
                    'password' => $password,
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            return [
                'success'       => true,
                'user_id'       => $data['user']['id'],
                'email'         => $data['user']['email'],
                'access_token'  => $data['access_token'],
                'refresh_token' => $data['refresh_token'],
                'expires_in'    => $data['expires_in'],
            ];

        } catch (ClientException $e) {
            $body = json_decode($e->getResponse()->getBody()->getContents(), true);

            $message = match ($body['error'] ?? '') {
                'invalid_grant' => 'Email atau kata sandi salah.',
                default         => 'Login gagal. Silakan coba lagi.',
            };

            return ['success' => false, 'message' => $message];
        }
    }

    // ── LOGOUT ──────────────────────────────────────────────
    public function logout(string $accessToken): void
    {
        try {
            $this->http->post('/auth/v1/logout', [
                'headers' => ['Authorization' => 'Bearer ' . $accessToken],
            ]);
        } catch (\Exception) {
            // silent — lanjut logout dari session
        }
    }
}
