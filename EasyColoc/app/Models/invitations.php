<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class invitations extends Model
{
    protected $fillable = ['colocation_id','email','token','status'];

    public function colocation(){
        return $this->belongsTo(Colocation::class);
    }
}
