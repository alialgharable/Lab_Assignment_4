@extends('layouts.layout')

@section('title', 'Recipes List')

@section('content')

    <ul class="list-group">
        @foreach ($recipes as $recipe)
            <li class="list-group-item">
                <h2>{{ $recipe->Name }}</h2>
                <p>{{ $recipe->Description }}</p>
                <p>{{ $recipe->Ingredients }}</p>
                <p>{{ $recipe->Instructions }}</p>

                <a href="{{ route('recipes.show', $recipe->id) }}" class="btn btn-info">View</a>
                <a href="{{ route('recipes.edit', $recipe->id) }}" class="btn btn-warning">Edit</a>

                <form action="{{ route('recipes.destroy', $recipe->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </li>

        @endforeach
    </ul>
@endsection