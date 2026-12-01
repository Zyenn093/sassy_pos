<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Redirect to Google OAuth
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Check if user already exists
            $user = User::where('email', $googleUser->getEmail())->first();
            
            if ($user) {
                // User exists, log them in
                Auth::login($user);
                $request = request();
                $request->session()->regenerate();
                $intended = (string) $request->session()->get('url.intended', '');
                if (preg_match('#^/(admin|staff|pos)(/|$)#i', $intended) === 1) {
                    $request->session()->forget('url.intended');
                }
                return redirect()->intended('/')->with('success', 'Welcome back, ' . $user->name . '!');
            }
            
            // Create new user
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'password' => Hash::make(uniqid()), // Random password since they use Google
                'email_verified_at' => now(), // Google emails are already verified
            ]);
            
            // Log the user in
            Auth::login($user);
            request()->session()->regenerate();
            $intended = (string) request()->session()->get('url.intended', '');
            if (preg_match('#^https?://#i', $intended) === 1
                || preg_match('#^/(admin|staff|pos)(/|$)#i', $intended) === 1) {
                request()->session()->forget('url.intended');
            }
            return redirect()->intended('/')->with('success', 'Welcome to Sassy Latte, ' . $user->name . '!');
            
        } catch (\Exception $e) {
            \Log::error('Google OAuth error: ' . $e->getMessage());
            return redirect()->route('user.login')
                ->with('error', 'Unable to login with Google. Please try again or use email/password.');
        }
    }
}
