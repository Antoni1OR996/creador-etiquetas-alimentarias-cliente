<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function authenticate(LoginRequest $request): RedirectResponse
    {
        if (Auth::attempt($request->validated())) {
            $request->session()->regenerate();

            return redirect()->intended(route('panel.labels.index'))
                ->with('status', 'Sessió iniciada.');
        }

        return back()->withErrors([
            'email' => 'Les credencials no coincidixen amb els nostres registres.',
        ])->onlyInput('email');
    }
}
