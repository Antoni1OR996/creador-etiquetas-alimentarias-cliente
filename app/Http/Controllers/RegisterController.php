<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class RegisterController extends Controller
{
    public function store(RegisterRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return to_route('login')->with('status', 'Compte creat correctament. Ja pots accedir.');
    }
}
