<?php

namespace App\Http\Controllers;

use App\Models\Adhesion;
use Illuminate\Http\Request;

class AdhesionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('colocations.index');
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
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Adhesion $adhesion)
    {
        return view('colocations.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Adhesion $adhesion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Adhesion $adhesions)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Adhesion $adhesions)
    {
        //
    }
}
