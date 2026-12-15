<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dish;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featuredDishes = Dish::with('category')
            ->available()
            ->featured()
            ->ordered()
            ->take(8)
            ->get();

        $categories = Category::active()->ordered()->withCount(['dishes' => fn ($q) => $q->available()])->get();

        return view('site.home', [
            'featuredDishes' => $featuredDishes,
            'categories' => $categories,
            'testimonials' => config('restaurant.testimonials'),
        ]);
    }
}
