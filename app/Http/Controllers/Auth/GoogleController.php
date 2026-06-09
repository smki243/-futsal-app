<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Exception;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->user();
            $finduser = User::where('google_id', $user->id)->first();

            if ($finduser) {
                Auth::login($finduser);
                return redirect()->intended('dashboard')->with('success', 'Selamat datang kembali!');
            } else {
                $newUser = User::updateOrCreate(['email' => $user->email], [
                    'name' => $user->name,
                    'google_id' => $user->id,
                    'google_token' => $user->token,
                    'avatar' => $user->avatar,
                    'password' => null, // Password nullable in migration
                ]);

                Auth::login($newUser);
                
                // Redirect to profile to complete details like Phone and Position
                return redirect()->route('profile.edit')->with('success', 'Registrasi berhasil! Silakan lengkapi nomor WA dan posisi bermain Anda.');
            }
        } catch (Exception $e) {
            return redirect('login')->with('error', 'Ada masalah saat login dengan Google.');
        }
    }
}
