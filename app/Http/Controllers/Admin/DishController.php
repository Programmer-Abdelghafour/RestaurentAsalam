<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DishRequest;
use App\Models\Category;
use App\Models\Dish;
use App\Services\DishImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DishController extends Controller
{
    public function __construct(private readonly DishImageUploader $uploader) {}

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'categorie' => ['nullable', 'integer'],
            'statut' => ['nullable', Rule::in(['disponible', 'indisponible', 'signature'])],
        ]);

        $dishes = Dish::with('category')
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where('name', 'like', "%{$term}%"))
            ->when($filters['categorie'] ?? null, fn ($q, $id) => $q->where('category_id', $id))
            ->when(($filters['statut'] ?? null) === 'disponible', fn ($q) => $q->where('is_available', true))
            ->when(($filters['statut'] ?? null) === 'indisponible', fn ($q) => $q->where('is_available', false))
            ->when(($filters['statut'] ?? null) === 'signature', fn ($q) => $q->where('is_featured', true))
            ->orderBy('category_id')
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        return view('admin.dishes.index', [
            'dishes' => $dishes,
            'categories' => Category::ordered()->get(),
            'filters' => $filters,
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.dishes.form', [
            'dish' => new Dish(['is_available' => true, 'category_id' => $request->integer('categorie') ?: null]),
            'categories' => Category::ordered()->get(),
        ]);
    }

    public function store(DishRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploader->store($request->file('image'));
        }

        $dish = Dish::create($data);

        return redirect()->route('admin.dishes.index')->with('success', "Plat « {$dish->name} » ajouté au menu.");
    }

    public function edit(Dish $dish): View
    {
        return view('admin.dishes.form', [
            'dish' => $dish,
            'categories' => Category::ordered()->get(),
        ]);
    }

    public function update(DishRequest $request, Dish $dish): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploader->store($request->file('image'), $dish);
        }

        $dish->update($data);

        return redirect()->route('admin.dishes.index')->with('success', "Plat « {$dish->name} » mis à jour.");
    }

    public function toggle(Request $request, Dish $dish): RedirectResponse
    {
        $field = $request->validate(['field' => ['required', Rule::in(['is_available', 'is_featured'])]])['field'];

        $dish->update([$field => ! $dish->{$field}]);

        return back()->with('success', "Plat « {$dish->name} » mis à jour.");
    }

    public function destroy(Dish $dish): RedirectResponse
    {
        $dish->delete();

        return redirect()->route('admin.dishes.index')->with('success', "Plat « {$dish->name} » supprimé.");
    }
}
