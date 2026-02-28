<?php

namespace App\Http\Controllers;

use App\Models\Adhesion;
use App\Models\Colocation;
use App\Models\Apayer;
use App\Models\Reputation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function Symfony\Component\Clock\now;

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

        if(Adhesion::where('user_id',Auth::user()->id)->whereNull('left_at')->exists()){
            return back()->with('error'," you can't create colocation" );
        }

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
        $adhesion = Adhesion::where('colocation_id',$colocation->id)->where('user_id',Auth::user()->id)->first();
        $hasDete = Apayer::where('user_id',$adhesion->user_id)->where('status','pending')->exists();

        if($adhesion->role == 'owner' && $hasDete){
            return redirect()->route('colocation')->with('error','Vous avez deja a dettes !');
        }

        if($adhesion->role == 'member' ){
            Reputation::create([
                'user_id' => Auth::user()->id,
                'reputation' => $hasDete? -1 : 1
            ]);
        }

        
        $adhesion->left_at = now();
        $adhesion->save();


        return redirect()->route('colocation');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Colocation $colocation)
    {
        //
    }
}
