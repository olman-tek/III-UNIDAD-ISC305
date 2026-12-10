<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departamento extends ModelBase
{
    use HasFactory;

    protected $table = 'departamentos';

    protected $fillable = ['nombre'];

    public function personas(): HasMany
    {
        return $this->hasMany(Persona::class, 'departamento_id');
    }
}
