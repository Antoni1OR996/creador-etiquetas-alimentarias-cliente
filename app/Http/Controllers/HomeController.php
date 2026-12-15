<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Label;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $categoryId = $request->integer('category');

        return view('home', [
            'labels' => Label::with(['user', 'category'])
                ->inCategory($categoryId)
                ->latest('id')
                ->paginate(6)
                ->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'categoryId' => $categoryId,
        ]);
    }
}
