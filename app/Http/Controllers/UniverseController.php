<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Universe;
use App\Models\Superheroe;



class UniverseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $universes = Universe::all();

        return view('universes.index', compact('universes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('universes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        Universe::create([
            'universe' => $request->universe,
            'company' => $request->Company,
            'age' => $request->age,
        ]);

        return redirect()->route('universes.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $universes = Universe::findOrFail($id);
        return view('universes.show', compact('universes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $universes = Universe::findOrFail($id);
        return view('universes.edit', compact('universes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $universes = Universe::findOrFail($id);

        $universes->update([
            'universe' => $request->universe,
            'company' => $request->Company,
            'age' => $request->age,
        ]);

        return redirect()->route('universes.show', $universes->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $universes = Universe::findOrFail($id);

        $superheroes = Superheroe::where('universe_id', $universes->id)->delete();
        /*foreach ($superheroes as $superhero) {
            $superhero->delete();
        }*/

        $universes->delete();

        return redirect()->route('universes.index');
    }
}
