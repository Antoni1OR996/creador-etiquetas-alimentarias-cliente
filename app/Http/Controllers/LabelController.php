<?php

namespace App\Http\Controllers;

use App\Support\SampleLabels;
use Illuminate\View\View;

class LabelController extends Controller
{
    public function show(string $id): View
    {
        $label = SampleLabels::find((int) $id);

        if ($label === null) {
            abort(404);
        }

        return view('labels.show', ['label' => ($label)]);
    }
}
