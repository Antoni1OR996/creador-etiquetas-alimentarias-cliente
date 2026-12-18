<?php

namespace App\Http\Controllers\Panel;

use App\Models\Category;
use App\Models\Label;
use Illuminate\View\View;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\LabelRequest;
use Illuminate\Support\Facades\Gate;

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

    public function store(LabelRequest $request): RedirectResponse
    {
        User::firstOrFail()->labels()->create($request->validated());

        return to_route('panel.labels.index')->with('status', 'Etiqueta guardada correctament.');
    }

    public function edit(Label $label): View
{
    Gate::authorize('update', $label);

    return view('panel.labels.edit', [
        'label' => $label,
        'categories' => Category::orderBy('name')->get(),
    ]);
}

public function update(LabelRequest $request, Label $label): RedirectResponse
{
    Gate::authorize('update', $label);

    $label->update($request->validated());

    return to_route('panel.labels.index')->with('status', 'Etiqueta actualitzada correctament.');
}

public function destroy(Label $label): RedirectResponse
{
    Gate::authorize('delete', $label);

    $label->delete();

    return to_route('panel.labels.index')->with('status', 'Etiqueta esborrada correctament.');
}
}
