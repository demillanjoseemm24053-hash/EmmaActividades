<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>  
        
    </head>
    <body>
        <h1>Edit Superhero</h1>

        <form action="{{ route('superheroes.update', $superheroes->id) }}" method="POST">
            @csrf
            @method('patch')
            <label> Name * </label>
            <input type="text" name="name" value="{{ $superheroes->name }}" />
            <br><br>

            <label> Real Name * </label>
            <input type="text" name="real_name" value="{{ $superheroes->real_name }}" />
            <br><br>

            <label> Gender * </label>
            <select name="gender">
                <option value="Male" @selected($superheroes->gender === 'Male')>Male</option>
                <option value="Female" @selected($superheroes->gender === 'Female')>Female</option>
            </select>
            <br><br>

            <label> Universe * </label>
            <select name="universe_id">
                @foreach($universes as $universe)
                    <option value="{{ $universe->id }}" @selected($superheroes->universe_id === $universe->id)>
                        {{ $universe->universe }}
                    </option>
                @endforeach
            </select>
            <br><br>

            <input type="submit" value="Edit Superhero" />
        </form>
    </body>
</html>