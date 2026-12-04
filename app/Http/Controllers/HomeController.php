<?php

namespace App\Http\Controllers;

use App\Support\SampleLabels;
use Illuminate\View\View;

class HomeController extends Controller
{

    public function __invoke(): View
    {
        return view('home', ['labels' => SampleLabels::all()]);
    }
}
