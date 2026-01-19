<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoriaModel extends Model
{
    protected $table      = 'categoria';
    protected $primaryKey = 'id_categoria';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'id_categoria',
        'nombre',
        'descripcion',
        'estado',
        'fecha_creacion',
        'fecha_eliminacion'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $cleanValidationRules = true;

    protected $validationRules      = [
        'id_categoria' => 'permit_empty|is_natural_no_zero',
        'nombre' => 'required|min_length[3]|max_length[20]|regex_match[/^[a-zA-Z0-9\s]{3,20}$/]|is_unique[categoria.nombre,id_categoria,{id_categoria}]',
        'descripcion' => 'permit_empty|max_length[500]|regex_match[/^[a-zA-Z0-9\s.,!?-]{0,500}$/]',
        'estado' => 'required|is_natural'
    ];

    protected $validationRulesCreate     = [
        'nombre' => 'required|min_length[3]|max_length[100]|regex_match[/^[a-zA-Z0-9\s]{3,100}$/]|is_unique[producto.nombre]',
        'descripcion' => 'permit_empty|max_length[500]|regex_match[/^[a-zA-Z0-9\s.,!?-]{0,500}$/]',
    ];

    protected $validationMessages   = [
        'nombre' => [
            'is_unique' => 'El nombre de la categoría ya existe.',
            'regex_match' => 'El nombre contiene caracteres no permitidos.',
            'min_length' => 'El nombre debe tener al menos 3 caracteres.',
            'max_length' => 'El nombre no debe exceder los 20 caracteres.'
        ],
        'descripcion' => [
            'regex_match' => 'La descripción contiene caracteres no permitidos.',
            'max_length' => 'La descripción no debe exceder los 500 caracteres.'
        ],
        'estado' => [
            'is_natural' => 'El estado debe ser un número natural válido.'
        ]
    ];
}
