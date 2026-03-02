<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vignette;

class VignetteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vignettes = Vignette::all()->load('vehicle');
        return response()->json($vignettes);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'type' => 'required|string|max:2',
            'category' => 'required|string',
            'year' => 'required|integer',
            'valid_from' => 'required|date',
            'valid_to' => 'required|date|after:valid_from',
        ]);

        $vignette = Vignette::create($validated);

        return response()->json($vignette, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vignette $vignette)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'type' => 'required|string|max:2',
            'category' => 'required|string',
            'year' => 'required|integer',
            'valid_from' => 'required|date',
            'valid_to' => 'required|date|after:valid_from',
        ]);

        $vignette->update($validated);

        return response()->json($vignette);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vignette $vignette)
    {
        $vignette->delete();
        return response()->json(null, 204);
    }
}
