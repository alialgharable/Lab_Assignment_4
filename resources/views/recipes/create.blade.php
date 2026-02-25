@extends('layouts.layout')
@section('title', 'Add a Recipe')

@section('content')
    <form action="{{route('recipes.store')}}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="RecipeName" class="form-label">Recipe Name</label>
            <input type="text" class="form-control" id="RecipeName" name="Name">
        </div>
        <div class="mb-3">
            <label for="RecipeDesc" class="form-label">Recipe Description</label>
            <div class="form-floating">
                <textarea class="form-control" id="RecipeDesc" style="height: 100px" name="Description"></textarea>
            </div>
        </div>
        <div class="mb-3">
            <label for="RecipeIngredients" class="form-label">Recipe Ingredients</label>
            <textarea class="form-control" id="RecipeIngredients" style="height: 100px" name="Ingredients"></textarea>
        </div>
        <div class="mb-3">
            <label for="RecipeInstructions" class="form-label">Recipe Instructions</label>
            <textarea class="form-control" id="RecipeInstructions" style="height: 100px" name="Instructions"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection