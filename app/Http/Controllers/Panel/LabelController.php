<?php

namespace App\Http\Controllers\Panel;

use App\Support\SampleLabels;
use Illuminate\View\View;

class LabelController
{
    public function index(): View
    {
        return view('panel.labels.index', ['labels' => SampleLabels::all()]);
    }
}
