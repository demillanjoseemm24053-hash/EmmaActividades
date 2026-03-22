<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>  
        
    </head>
    <body>
        <h1>Edit Universe</h1>

        <form action="{{ route('universes.update', $universes->id) }}" method="POST">
            @csrf
            @method('patch')

            <label> Name * </label>
            <input type="text" name="universe" value="{{ $universes->universe }}" />
            <br><br>

            <label> Company * </label>
            <select name="Company">
                <option value="DC" @selected($universes->Company === 'DC')>DC</option>
                <option value="Marvel" @selected($universes->Company === 'Marvel')>Marvel</option>
            </select>
            <br><br>

            <label> Age * </label>
            <input type="text" name="age" value="{{ $universes->age }}">
            <br><br>

            <input type="submit" value="Edit Universe" />
        </form>
    </body>
</html>