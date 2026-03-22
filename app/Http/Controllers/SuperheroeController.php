<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Superheroe;
use App\Models\Universe;


class SuperheroeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $superheroes = Superheroe::with('universe')->get();

        return view('superheroes.index', compact('superheroes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $universes = Universe::all();

        return view('superheroes.create', compact('universes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Superheroe::create([
            'name' => $request->name,
            'real_name' => $request->real_name,
            'gender' => $request->gender,
            'universe_id' => $request->universe_id
        ]);

        return redirect()->route('superheroes.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $superheroes = Superheroe::findOrFail($id);
        return view('superheroes.show', compact('superheroes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $superheroes = Superheroe::findOrFail($id);
        $universes = Universe::all();
        return view('superheroes.edit', compact('superheroes', 'universes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $superheroes = Superheroe::findOrFail($id);

        $superheroes->update([
            'name' => $request->name,
            'real_name' => $request->real_name,
            'gender' => $request->gender,
            'universe_id' => $request->universe_id
        ]);

        return redirect()->route('superheroes.show', $superheroes->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $superheroes = Superheroe::findOrFail($id);

        $universes = Universe::where('id', $superheroes->universe_id)->first();

        $superheroes->delete();

        return redirect()->route('superheroes.index');
    }
}
