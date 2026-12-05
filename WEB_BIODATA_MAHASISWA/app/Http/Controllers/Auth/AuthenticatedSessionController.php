<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\Biodata;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Show the login form.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Authenticate the user and start a session.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $identifier = $request->string('email')->trim()->toString();
        $password = $request->string('password')->toString();

        $email = filter_var($identifier, FILTER_VALIDATE_EMAIL)
            ? $identifier
            : Biodata::query()->with('user')->where('nim', $identifier)->first()?->user?->email;

        if (! $email || ! Auth::attempt(['email' => $email, 'password' => $password], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email/NIM atau password yang Anda masukkan salah.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('biodata.index'))
            ->with('success', 'Selamat datang, '.$request->user()->name.'.');
    }

    /**
     * End the authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Anda telah berhasil keluar.');
    }
}
