<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Persona extends Model
{
    public function telefonos(): HasMany
    {
        return $this->hasMany(PersonaTelefono::class);
    }
}
