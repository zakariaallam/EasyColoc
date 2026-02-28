<?php

namespace App\Http\Controllers;

use App\Models\Adhesion;
use App\Models\Colocation;
use App\Models\User;
use Illuminate\Http\Request;

class AdhesionController extends Controller
{
    
    public function index()
    {
        $adhesionAll = Adhesion::all();
        $AllUsers = User::all()->count();
        $AllColocation = Colocation::all()->count();

        return view('admin.dashboard',compact('adhesionAll','AllUsers','AllColocation'));
    }

    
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
