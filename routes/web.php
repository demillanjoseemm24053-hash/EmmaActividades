<?php

use Illuminate\Support\Facades\Route;
use App\Models\Superheroe;
use App\Models\Universe;

Route::get('/', function (){
    return view('welcome');
});

/*

******** SUPERHEROE ********

*/

Route::get('/superheroe', function (){

//create

    $superheroe = Superheroe::where('name','Batman')->first();
    if(!$superheroe){
        $superheroe = Superheroe::create([
            'name' => 'Batman',
            'real_name' => 'Bruce Wayne',
            'gender' => 'Male',
            'universe_id' => 2
        ]);
    }

    $superheroe = Superheroe::where('name', 'Wonder Woman')->first();
    if(!$superheroe){
        $superheroe = Superheroe::create([
            'name' => 'Wonder Woman',
            'real_name' => 'Diana Prince',
            'gender' => 'Female',
            'universe_id' => 3
        ]);
    }

    $superheroe = Superheroe::where('name', 'Spiderman')->first();
    if(!$superheroe){
        $superheroe = Superheroe::create([
            'name' => 'Spiderman',
            'real_name' => 'Peter Parker',
            'gender' => 'Male',
            'universe_id' => 1
        ]);
    }

    $superheroe = Superheroe::where('name', 'Iron Man')->first();
    if(!$superheroe){
        $superheroe = Superheroe::create([
            'name' => 'Iron Man',
            'real_name' => 'Tony Stark',
            'gender' => 'Male',
            'universe_id' => 1
        ]);
    }

// UPDATE Spiderman
    /*$superheroe = Superheroe::where('name','Spiderman')->first();
    if($superheroe){
        $superheroe->update([
            'real_name' => 'Peter Benjamin Parker'
        ]);
    }*/

    /*$superheroe = Superheroe::where('name','Iron Man')->first();
    if($superheroe){
        $superheroe->update([
            'universe_id' => 4
        ]);
    }*/

        
//read
    $superheroe = Superheroe::with('universe')->get();

    //Buscar superhéroe por ID
    /*$superheroe = Superheroe::with('universe')->find(1);*/

    //Obtener solo superhéroes de un universo
    /*$superheroes = Superheroe::where('universe_id', 2)->get();*/
    
    //Obtner según género male/female
    /*$superheroe = Superheroe::where('gender', 'male')->get();*/

    return response()->json([
        'superheroe' => $superheroe
    ]);
});


/*

******** UNIVERSE ********


*/

Route::get('/universe', function (){

//crate
    $universe = Universe::where('universe', 'U6')->first();
    if(!$universe){
        $universe = Universe::create([
            'universe' => 'U6',
            'company' => 'Marvel',
            'age' => 'Modern'
        ]);
    }   


// UPDATE U1
    /*$universe = Universe::where('universe','U1')->first();
    if($universe){
        $universe->update([
            'age' => 'Golden'
        ]);
    }*/

//read
    $universes = Universe::with('superheroe')->get();

    //Buscar universo por nombre
    /*$universe = Universe::where('universe','U1')->first();*/

    //Buscar universo por ID
    /*$universe = Universe::where('universe','U1')->first();*/
    
    //Obtener universos Marvel/DC
    /*$universes = Universe::where('company','Marvel')->get()*/

    return response()->json([
        'universe' => $universe
    ]);
});