<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $categories = Category::active()
            ->ordered()
            ->with('availableDishes')
            ->get();

        $activeCategory = $categories->firstWhere('slug', $request->query('categorie'))?->slug;

        return view('site.menu', [
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'search' => $search,
        ]);
    }
}
