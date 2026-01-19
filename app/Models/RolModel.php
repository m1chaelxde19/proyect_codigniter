<?php

namespace App\Models;

use CodeIgniter\Model;

class RolModel extends Model
{
    protected $table      = 'rol';
    protected $primaryKey = 'id_rol';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'id_rol',
        'nombre_rol'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $cleanValidationRules = true;

    protected $validationRules      = [
        'id_rol' => 'permit_empty|is_natural_no_zero',
        'nombre_rol' => 'required|regex_match[/^[a-zA-Z0-9_]{3,15}$/]|is_unique[rol.nombre_rol,id_rol,{id_rol}]'
    ];

    protected $validationRulesCreate      = [
        'nombre_rol' => 'required|regex_match[/^[a-zA-Z0-9_]{3,15}$/]|is_unique[rol.nombre_rol]'
    ];

    protected $validationMessages = [
        'id_rol' => ['is_natural_no_zero' => 'El id del rol solo debe ser un numero natural y no negativo'],
        'nombre_rol' => [
            'required' => 'El nombre del rol es requerido',
            'regex_match' => 'El nombre del rol debe tener de 3 a 15 caractereres, no debe conntener simbolos especiales'
        ]
    ];
}
