<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $category = $request->query('category');
        $search = $request->query('search');

        $recipes = Recipe::query()
        ->when($category, function ($query, $category) {
            return $query->where('category', $category);
        })->when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%");
        })
            ->latest()
            ->paginate(6)
            ->withQueryString();

        $categories = ['Makanan Utama', 'Jajanan', 'Minuman', 'Sambal', 'Kue'];

        return view('recipes.index', compact('recipes', 'categories', 'category', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('recipes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'origin' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'image' => 'required|url',
            'description' => 'required|string|min:10'
        ]);

        $validated['user_id'] = $request->user()->id;

        Recipe::create($validated);

        return redirect()->route('recipes.index')->with('success', 'Resep baru berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(Recipe $recipe)
    {
        return view('recipes.show', compact('recipe'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recipe $recipe)
    {

        Gate::authorize('update', $recipe);

        return view('recipes.edit', compact('recipe'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Recipe $recipe)
    {

        Gate::authorize('update', $recipe);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'origin' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'image' => 'required|url',
            'description' => 'required|string|min:10'
        ]);

        $recipe->update($validated);

        return redirect()->route('recipes.index')->with('success', 'Resep Berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Recipe $recipe)
    {
        Gate::authorize('delete', $recipe);

        $recipe->delete();

        return redirect()->route('recipes.index')->with('success', 'Resep berhasil di hapus');
    }
}
