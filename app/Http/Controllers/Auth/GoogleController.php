<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class GoogleController extends Controller
{
    /**
     * Redirect to Google OAuth.
     * Note: Requires Laravel Socialite to be installed and configured.
     */
    public function redirectToGoogle(): RedirectResponse
    {
        try {
            return Socialite::driver('google')
                ->setHttpClient(new \GuzzleHttp\Client([
                    'verify' => $this->sslVerifyOption()
                ]))
                ->redirect();
        } catch (Exception $e) {
            return redirect()->route('login')->with('error', 'Login dengan Google belum dikonfigurasi. Error: ' . $e->getMessage());
        }
    }

    /**
     * Handle Google OAuth callback.
     */
    public function handleGoogleCallback(): RedirectResponse
    {
        try {
            // stateless(): matikan validasi state session (sering gagal di
            // lingkungan lokal/XAMPP karena cookie session tidak ikut terbawa
            // saat redirect balik dari Google)
            $googleUser = Socialite::driver('google')
                ->setHttpClient(new \GuzzleHttp\Client([
                    'verify' => $this->sslVerifyOption()
                ]))
                ->stateless()
                ->user();

            // Find existing user by google_id or email
            $user = User::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            if ($user) {
                // Update existing user with Google info
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'google_token' => $googleUser->token,
                    'google_refresh_token' => $googleUser->refreshToken,
                ]);
            } else {
                // Create new user
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'username' => $this->generateUniqueUsername($googleUser->getEmail()),
                    'google_id' => $googleUser->getId(),
                    'google_token' => $googleUser->token,
                    'google_refresh_token' => $googleUser->refreshToken,
                    'password' => Hash::make(Str::random(24)), // Random password for Google users
                    'role' => 'user', // Default role - TIDAK MENGUBAH ROLE ADMIN
                    'email_verified_at' => now(), // Auto-verify Google users
                ]);
            }

            // Login user
            Auth::login($user, true);

            // Redirect based on role (MULTI-ROLE SUPPORT)
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('success', 'Selamat datang, Admin!');
            }

            return redirect()->route('dashboard')->with('success', 'Login dengan Google berhasil!');

        } catch (Exception $e) {
            // Log error untuk debugging
            \Log::error('Google OAuth Error: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('login')->withErrors([
                'email' => 'Gagal login dengan Google: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Generate unique username from email.
     */
    private function generateUniqueUsername(string $email): string
    {
        $username = Str::before($email, '@');
        $username = Str::slug($username, '');
        
        // Check if username exists
        $originalUsername = $username;
        $counter = 1;
        
        while (User::where('username', $username)->exists()) {
            $username = $originalUsername . $counter;
            $counter++;
        }
        
        return $username;
    }

    /**
     * Path CA bundle untuk verifikasi SSL Guzzle: pakai nilai php.ini
     * dulu, lalu fallback ke lokasi umum cacert.pem XAMPP/Laragon.
     */
    private function sslVerifyOption(): mixed
    {
        foreach (['curl.cainfo', 'openssl.cafile'] as $ini) {
            $path = ini_get($ini);
            if ($path && is_file($path)) {
                return $path;
            }
        }

        foreach ([
            'C:\\xampp\\php\\extras\\ssl\\cacert.pem',
            'C:\\laragon\\bin\\php\\php-8.3.16-Win32-vs16-x64\\extras\\ssl\\cacert.pem',
        ] as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return true;
    }
}
