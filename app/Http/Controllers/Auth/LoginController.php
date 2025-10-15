<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = \App\Models\User::where('email', $request->email)->first();

        // Check if user exists
        if (!$user) {
            $this->incrementFailedAttempts($request->ip());
            throw ValidationException::withMessages([
                'email' => ['Las credenciales proporcionadas son incorrectas.'],
            ]);
        }

        // Check if user is locked
        if ($user->isLocked()) {
            $remainingTime = $user->locked_until->diffInMinutes(now());
            throw ValidationException::withMessages([
                'email' => ["Cuenta bloqueada. Inténtalo nuevamente en {$remainingTime} minutos."],
            ]);
        }

        // Check if user needs password change
        if ($user->needsPasswordChange()) {
            return redirect()->route('password.change')->with('warning', 'Debes cambiar tu contraseña antes de continuar.');
        }

        // Check if user has two-factor enabled (for future implementation)
        if ($user->hasTwoFactorEnabled()) {
            // Handle 2FA (for future implementation)
            return redirect()->route('two-factor.challenge');
        }

        // Attempt login
        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $user->recordSuccessfulLogin($request->ip());

            // Audit login
            \App\Models\Audit::create([
                'user_id' => $user->id,
                'action' => 'login',
                'table_name' => 'users',
                'record_id' => $user->id,
                'old_values' => null,
                'new_values' => ['login_successful' => true],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        // Login failed
        $user->recordLoginAttempt($request->ip());

        // Audit failed login
        \App\Models\Audit::create([
            'user_id' => $user->id,
            'action' => 'login_failed',
            'table_name' => 'users',
            'record_id' => $user->id,
            'old_values' => null,
            'new_values' => ['login_failed' => true],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        throw ValidationException::withMessages([
            'email' => ['Las credenciales proporcionadas son incorrectas.'],
        ]);
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            // Audit logout
            \App\Models\Audit::create([
                'user_id' => $user->id,
                'action' => 'logout',
                'table_name' => 'users',
                'record_id' => $user->id,
                'old_values' => null,
                'new_values' => ['logout_successful' => true],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Increment failed login attempts for IP.
     */
    private function incrementFailedAttempts(string $ip)
    {
        // You could implement IP-based rate limiting here
        // For now, we'll just log the attempt
    }
}
