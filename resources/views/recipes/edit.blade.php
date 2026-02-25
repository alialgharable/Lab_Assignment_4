@extends('layouts.layout')

@section('title', 'Edit Recipe')

@section('content')
    <h2>Edit Recipe</h2>

    <form action="{{ route('recipes.update', $recipe->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="RecipeName" class="form-label">Recipe Name</label>
            <input type="text" class="form-control" id="RecipeName" name="Name" value="{{ old('Name', $recipe->Name) }}"
                required>
        </div>

        <div class="mb-3">
            <label for="RecipeDesc" class="form-label">Recipe Description</label>
            <textarea class="form-control" id="RecipeDesc" name="Description" style="height: 100px"
                required>{{ old('Description', $recipe->Description) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="RecipeIngredients" class="form-label">Recipe Ingredients</label>
            <textarea class="form-control" id="RecipeIngredients" name="Ingredients" style="height: 100px"
                required>{{ old('Ingredients', $recipe->Ingredients) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="RecipeInstructions" class="form-label">Recipe Instructions</label>
            <textarea class="form-control" id="RecipeInstructions" name="Instructions" style="height: 100px"
                required>{{ old('Instructions', $recipe->Instructions) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update Recipe</button>
    </form>
@endsection