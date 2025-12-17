<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GtvResidencia extends Model
{
    use HasFactory;

    // Nombre exacto de la tabla en la BD
    protected $table = 'gtv_residencias';

    // Permitir asignación masiva
    protected $fillable = [
        'no_de_control',
        'periodo',
        'proyecto',
        'opcion',
        'num_residentes',
        'nombre_empresa',
        'giro',
        'rfc',
        'domicilio_dependencia',
        'colonia_dependencia',
        'cp_dependencia',
        'fax_dependencia',
        'tel_dependencia',
        'mision',
        'titular',
        'puesto_titular'
    ];

    // Si tu tabla NO tiene timestamps (created_at, updated_at)
    public $timestamps = false;
}
