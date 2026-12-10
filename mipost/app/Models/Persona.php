<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Persona extends ModelBase
{
    use HasFactory;

    protected $table = 'personas';

    protected $fillable = [
        'dni',
        'nombre',
        'fecha_nacimiento',
        'departamento_id',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
        ];
    }

    public function departamento(): BelongsTo
    {
        return $this->belongsTo(Departamento::class, 'departamento_id')->withTrashed();
    }
}
