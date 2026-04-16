<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    private $url;
    private $key;

    public function __construct()
    {
        $this->url = env('SUPABASE_URL');
        $this->key = env('SUPABASE_KEY');
    }

    // 🔐 REGISTER
    public function register(Request $request)
    {
        $response = Http::withHeaders([
            'apikey' => $this->key,
            'Content-Type' => 'application/json'
        ])->post($this->url . '/auth/v1/signup', [
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if ($response->successful()) {
            $data = $response->json();

            // 🔍 ambil user id aman
            $userId = $data['user']['id'] ?? $data['id'] ?? null;

            if (!$userId) {
                return back()->withErrors('Gagal ambil user dari Supabase');
            }

            // simpan ke tabel users supabase
            Http::withHeaders([
                'apikey' => $this->key,
                'Authorization' => 'Bearer ' . $this->key,
                'Content-Type' => 'application/json'
            ])->post($this->url . '/rest/v1/users', [
                'auth_id' => $userId,
                'name' => $request->name,
                'email' => $request->email,
                'role' => 'admin'
            ]);
            dd($response->json());

            return redirect()->route('login.page')->with('success', 'Registrasi berhasil!');
        }

        return back()->withErrors(['email' => 'Gagal registrasi']);
    }

    public function showRegister()
    {
        return view('auth.registerPage'); // sesuaikan path blade kamu
    }

    // 🔑 LOGIN
    public function login(Request $request)
    {
        $response = Http::withHeaders([
            'apikey' => $this->key,
            'Content-Type' => 'application/json'
        ])->post($this->url . '/auth/v1/token?grant_type=password', [
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if ($response->successful()) {
            $data = $response->json();

            // simpan session
            session([
                'user' => $data['user'],
                'access_token' => $data['access_token']
            ]);

            return redirect()->route('dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    public function showLogin()
    {
        return view('auth.loginPage');
    }

    // 🚪 LOGOUT
    public function logout()
    {
        session()->flush();
        return redirect()->route('login');
    }
}
