<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\PasswordReset;
use Carbon\Carbon;

class PasswordResetController extends Controller
{
    /**
     * Show the form for creating a new password reset request.
     */
    public function create()
    {
        return view('auth.forgot-password');
    }

    /**
     * Store a newly created password reset request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No se encontró ningún usuario con este correo electrónico.']);
        }

        // Delete existing reset tokens for this email
        PasswordReset::where('email', $request->email)->delete();

        // Create new reset token
        $token = Str::random(64);
        $expiresAt = Carbon::now()->addHour();

        PasswordReset::create([
            'email' => $request->email,
            'token' => hash('sha256', $token),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'expires_at' => $expiresAt,
        ]);

        // Send email (you would implement this)
        // Mail::to($user->email)->send(new PasswordResetMail($token, $user));

        return back()->with('success', 'Se ha enviado un enlace de recuperación a tu correo electrónico.');
    }

    /**
     * Show the form for resetting password.
     */
    public function edit(Request $request)
    {
        $token = $request->query('token');
        $email = $request->query('email');

        if (!$token || !$email) {
            return redirect()->route('login')->withErrors(['error' => 'Enlace de recuperación inválido.']);
        }

        $reset = PasswordReset::where('email', $email)
                             ->where('token', hash('sha256', $token))
                             ->where('is_used', false)
                             ->first();

        if (!$reset || $reset->isExpired()) {
            return redirect()->route('login')->withErrors(['error' => 'Enlace de recuperación expirado o inválido.']);
        }

        return view('auth.reset-password', compact('token', 'email'));
    }

    /**
     * Update the user's password.
     */
    public function update(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
        ]);

        $reset = PasswordReset::where('email', $request->email)
                             ->where('token', hash('sha256', $request->token))
                             ->where('is_used', false)
                             ->first();

        if (!$reset || $reset->isExpired()) {
            return back()->withErrors(['error' => 'Enlace de recuperación inválido o expirado.']);
        }

        $user = User::where('email', $request->email)->first();
        $user->update([
            'password' => Hash::make($request->password),
            'force_password_change' => false, // Reset force password change
        ]);

        $reset->markAsUsed();

        return redirect()->route('login')->with('success', 'Contraseña actualizada exitosamente.');
    }
}
