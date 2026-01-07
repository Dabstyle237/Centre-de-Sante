<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        // Évite les erreurs si les tables de rôles ne sont pas migrées
        if (Schema::hasTable('roles') && Schema::hasTable('model_has_roles') && method_exists($user, 'hasRole')) {
            if ($user->hasRole('admin')) {
                return redirect()->intended(route('patients.index', absolute: false));
            }
            if ($user->hasRole('doctor')) {
                return redirect()->intended(route('appointments.index', absolute: false));
            }
            if ($user->hasRole('receptionist')) {
                return redirect()->intended(route('appointments.index', absolute: false));
            }
            if ($user->hasRole('patient')) {
                return redirect()->intended(route('profile.edit', absolute: false));
            }
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
