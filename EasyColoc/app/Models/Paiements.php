<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiements extends Model
{
    protected $fillable = ['amount','apayer_id'];
    
    public function apayer(){
        return $this->belongsTo(Apayer::class);
    }
}
