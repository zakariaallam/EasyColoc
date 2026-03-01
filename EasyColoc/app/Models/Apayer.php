<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class apayer extends Model
{
    protected $fillable = ['montant','status','user_id','depenser_id'];

    public function user(){
        return $this->belongsTo(User::class);

    }
    
    public function depenser(){
        return $this->belongsTo(Depenser::class);
    }

    public function paiements(){
        return $this->hasMany(Paiements::class);
    }


}
