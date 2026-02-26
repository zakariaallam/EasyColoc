<?php

namespace App\Http\Controllers;

use App\Models\Adhesion;
use App\Models\Colocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ColocationController extends Controller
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
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string' 
        ]);

        $colocation = Colocation::create([
            'titel' => $request->title,
            'description' => $request->description,
            'status' => 'Active'
        ]);

        Adhesion::create([
            'colocation_id' => $colocation->id,
            'user_id' => Auth::user()->id,
            'role' => 'owner',
            'joined_at' => now()
        ]);

        return redirect()->route('colocation.show',$colocation);
    }

    /**
     * Display the specified resource.
     */
    public function show(Colocation $colocation)
    {
        return view('colocations.show',compact('colocation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Colocation $colocation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Colocation $colocation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Colocation $colocation)
    {
        //
    }
}
