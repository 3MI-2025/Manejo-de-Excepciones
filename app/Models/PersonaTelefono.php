<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonaTelefono extends Model
{
    protected $hidden = [
        'persona_id',
        'created_at', 
        'updated_at', 
        'id'
    ];
}
