<?php

namespace App\Http\Controllers;

use App\Models\Label;
use Illuminate\View\View;

class HomeController extends Controller
{

    public function __invoke(): View
    {
        return view('home', [
            'labels' => Label::with(['user', 'category'])->latest('id')->paginate(6),
        ]);
    }
}
