<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UniverseController;
use App\Http\Controllers\SuperheroeController;


Route::get('/', function (){
    $superheroes = Superheroe::where('gender', 'Male')->get();


     return response()->json([
        'superheroes' => $superheroes
    ]);
});

//Route::get('/universes', [UniverseController::class, 'index']);

Route::resource('universes', UniverseController::class);

Route::resource('superheroes', SuperheroeController::class);


/*

******** SUPERHEROE ********


Route::get('/superheroe', function (){

//create

    $superheroes = Superheroe::where('name','Batman')->first();
    if(!$superheroes){
        $superheroes = Superheroe::create([
            'name' => 'Batman',
            'real_name' => 'Bruce Wayne',
            'gender' => 'Male',
            'universe_id' => 2
        ]);
    }

    $superheroes = Superheroe::where('name', 'Wonder Woman')->first();
    if(!$superheroes){
        $superheroes = Superheroe::create([
            'name' => 'Wonder Woman',
            'real_name' => 'Diana Prince',
            'gender' => 'Female',
            'universe_id' => 3
        ]);
    }

    $superheroes = Superheroe::where('name', 'Spiderman')->first();
    if(!$superheroes){
        $superheroes = Superheroe::create([
            'name' => 'Spiderman',
            'real_name' => 'Peter Parker',
            'gender' => 'Male',
            'universe_id' => 1
        ]);
    }

    $superheroes = Superheroe::where('name', 'Iron Man')->first();
    if(!$superheroes){
        $superheroes = Superheroe::create([
            'name' => 'Iron Man',
            'real_name' => 'Tony Stark',
            'gender' => 'Male',
            'universe_id' => 1
        ]);
    }

// UPDATE Spiderman
    $superheroes = Superheroe::where('name','Spiderman')->first();
    if($superheroes){
        $superheroes->update([
            'real_name' => 'Peter Benjamin Parker'
        ]);
    

    $superheroes = Superheroe::where('name','Iron Man')->first();
    if($superheroes){
        $superheroes->update([
            'universe_id' => 4
        ]);
    

        
//read
    $superheroes = Superheroe::with('universe')->get();

    //Buscar superhéroe por ID
    $superheroes = Superheroe::with('universe')->find(1);

    //Obtener solo superhéroes de un universo
    $superheroes = Superheroe::where('universe_id', 2)->get();
    
    //Obtner según género male/female
    $superheroes = Superheroe::where('gender', 'male')->get();

    return response()->json([
        'superheroes' => $superheroes
    ]);
});




******** UNIVERSE ********




Route::get('/universe', function (){

//crate
    $universes = Universe::where('universe', 'U6')->first();
    if(!$universes){
        $universes = Universe::create([
            'universe' => 'U6',
            'company' => 'Marvel',
            'age' => 'Modern'
        ]);
    }   


// UPDATE U1
    $universes = Universe::where('universe','U1')->first();
    if($universes){
        $universes->update([
            'age' => 'Golden'
        ]);


//read
    $universes = Universe::with('superheroes')->get();

    Buscar universo por nombre
    $universes = Universe::where('universe','U1')->first();

    Buscar universo por ID
    $universes = Universe::where('universe','U1')->first();
    
    Obtener universos Marvel/DC
    $universes = Universe::where('company','Marvel')->get()
    

*/