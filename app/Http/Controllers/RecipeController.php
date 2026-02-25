<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $recipes = Recipe::all();
        return View('recipes.index', compact('recipes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return View('recipes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'Name' => 'required',
            'Description' => 'required',
            'Ingredients' => 'required',
            'Instructions' => 'required',
        ]);

        Recipe::create([
            'Name' => $request->Name,
            'Description' => $request->Description,
            'Ingredients' => $request->Ingredients,
            "Instructions" => $request->Instructions,
        ]);


        return redirect()->route('recipes.index')->with('success', 'Recipe added!');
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
        return View('recipes.edit', compact('recipe'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Recipe $recipe)
    {
        $request->validate([
            'Name' => 'required|max:255',
            'Description' => 'required',
            'Ingredients' => 'required',
            'Instructions' => 'required',
        ]);

        $recipe->update($request->only([
            'Name',
            'Description',
            'Ingredients',
            'Instructions'
        ]));

        return redirect()->route('recipes.index')->with('success', 'Recipe updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Recipe $recipe)
    {
        $recipe->delete(); // deletes the row from the database
        return redirect()->route('recipes.index')->with('success', 'Recipe deleted!');
    }
}
