<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Colocation extends Model
{
    protected $fillable = ['titel','description','status'];
    public function adhesions(){
        return $this->hasMany(Adhesion::class);
    }
    public function depenser(){
        return $this->belongsTo(Depenser::class);
    }
    public function invitations(){
        return $this->hasMany(invitations::class);
    }
}
