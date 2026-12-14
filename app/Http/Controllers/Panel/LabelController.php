<?php

namespace App\Http\Controllers\Panel;

use App\Models\Category;
use App\Models\Label;
use Illuminate\View\View;

class LabelController
{
    public function index(): View
    {
        return view('panel.labels.index', ['labels' => Label::with('category')->get()]);
    }

    public function create(): View
    {
        return view('panel.labels.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
