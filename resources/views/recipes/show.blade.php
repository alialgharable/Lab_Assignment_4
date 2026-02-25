@extends('layouts.layout')

@section('title', $recipe->Name)

@section('content')
    <h2>{{ $recipe->Name }}</h2>

    <p><strong>Description:</strong> {{ $recipe->Description }}</p>

    <p><strong>Ingredients:</strong></p>
    <p>{{ $recipe->Ingredients }}</p>

    <p><strong>Instructions:</strong></p>
    <p>{{ $recipe->Instructions }}</p>

    <a href="{{ route('recipes.index') }}" class="btn btn-secondary">Back to Recipes</a>
    <a href="{{ route('recipes.edit', $recipe->id) }}" class="btn btn-warning">Edit</a>
@endsection