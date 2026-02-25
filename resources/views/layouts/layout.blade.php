<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <header>
        <h1>My Recipe Manager</h1>
        <nav>
            <a href="{{ route('recipes.index') }}">Home</a>
            <a href="{{ route('recipes.create') }}">Add Recipe</a>>
        </nav>
        <hr>
    </header>

    <main>
        @yield('content')
    </main>

</body>

</html>