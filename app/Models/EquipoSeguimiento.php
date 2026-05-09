<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipoSeguimiento extends Model
{
    protected $table = 'equipo_seguimiento';
    public $timestamps = false;

    protected $fillable = [
        'id_equipo',
        'tipo_usuario',
        'id_usuario',
        'created_at',
    ];

    protected $casts = [
        'id_equipo'  => 'integer',
        'created_at' => 'datetime',
    ];

    public function equipo()
    {
        return $this->belongsTo(Equipo::class, 'id_equipo', 'id_equipo');
    }
}
