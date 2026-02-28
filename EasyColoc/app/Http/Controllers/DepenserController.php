<?php

namespace App\Http\Controllers;

use App\Models\Adhesion;
use App\Models\Colocation;
use App\Models\Depenser;
use App\Models\Apayer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function Ramsey\Uuid\v1;

class DepenserController extends Controller
{
    
    public function index()
    {
        $totalDepense = Depenser::where('user_id',Auth::user()->id)->sum('montant');
        $totalColocationIsOwner = Adhesion::where('user_id',Auth::user()->id)->where('role','owner')->where('left_at',null)->count();
        return view("dashboard",compact('totalDepense','totalColocationIsOwner'));
    }

    
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Colocation $colocation)
    {
        $request->validate([
            'title' => 'required|string',
            'amount' => 'required|numeric',
            'apayer_id' => 'required|exists:users,id',
            'categorie_id' => 'required|exists:categories,id',
            'date' => 'required|date|before:today'
        ]);
        
        $members = Adhesion::where('colocation_id',$colocation->id)->get();
        $montant = $request->amount/count($members);

        $depenser = Depenser::create([
            'titel' => $request->title,
            'montant' => $request->amount,
            'categorie_id' => $request->categorie_id,
            'colocation_id' => $colocation->id,
            'user_id' => $request->apayer_id,
            'date' => $request->date
        ]);

        for($i = 0; $i < count($members); $i++){

           Apayer::create([
            'montant' => $montant,
            'status' => $members[$i]->user_id == $request->apayer_id ? 'done' : 'pending',
            'user_id' => $members[$i]->user_id,
            'depenser_id' => $depenser->id,
        ]);
        
        }
         

        return redirect()->route('depenser.index',[
            'colocation' => $colocation,
        ])->with('success','Depense created');
                        
    }

    /**
     * Display the specified resource.
     */
    public function show(Colocation $colocation)
    {
        return view("colocations.show",compact('colocation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Depenser $depenser)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Depenser $depenser)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Depenser $depenser)
    {
        //
    }
}
