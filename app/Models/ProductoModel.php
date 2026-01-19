<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductoModel extends Model
{
    protected $table      = 'producto';
    protected $primaryKey = 'id_producto';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'id_producto',
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'estado',
        'id_usuario',
        'id_categoria',
        'fecha_creacion',
        'fecha_eliminacion'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected $cleanValidationRules = true;

    // Validation rules
    protected $validationRules      = [
        'id_producto' => 'permit_empty|is_natural_no_zero',
        'nombre' => 'required|min_length[3]|max_length[100]|regex_match[/^[a-zA-Z0-9 \/\\-]{3,100}$/]|is_unique[producto.nombre,id_producto,{id_producto}]',
        'descripcion' => 'permit_empty|max_length[500]|regex_match[/^[a-zA-Z0-9\s.,!?-]{0,500}$/]',
        'precio' => 'required|decimal',
        'stock' => 'required|is_natural',
        'estado' => 'required|is_natural',
        'id_usuario' => 'required|is_natural_no_zero',
        'id_categoria' => 'required|is_natural_no_zero',
    ];

    protected $validationRulesCreate     = [
        'nombre' => 'required|min_length[3]|max_length[100]|regex_match[/^[a-zA-Z0-9_ \/\\-]{3,100}$/]|is_unique[producto.nombre]',
        'descripcion' => 'permit_empty|max_length[500]|regex_match[/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚüÜ\s.,!?-]{0,500}$/]',
        'precio' => 'required|decimal',
        'stock' => 'required|is_natural',
        'id_usuario' => 'required|is_natural_no_zero',
        'id_categoria' => 'required|is_natural_no_zero',
    ];

    protected $validationMessages   = [
        'nombre' => [
            'is_unique' => 'El nombre del producto ya existe.',
            'regex_match' => 'El nombre contiene caracteres no permitidos.',
            'min_length' => 'El nombre debe tener al menos 3 caracteres.',
            'max_length' => 'El nombre no debe exceder los 100 caracteres.'
        ],
        'precio' => [
            'decimal' => 'El precio debe ser un número decimal válido.'
        ],
        'stock' => [
            'is_natural' => 'El stock debe ser un número natural (0 o mayor).'
        ],
        'descripcion' => [
            'regex_match' => 'La descripción contiene caracteres no permitidos.',
            'max_length' => 'La descripción no debe exceder los 500 caracteres.'
        ],
        'estado' => [
            'is_natural' => 'El estado debe ser un número natural.'
        ],
        'id_usuario' => [
            'is_natural_no_zero' => 'El ID de usuario debe ser un número natural mayor que cero.'
        ],
        'id_categoria' => [
            'is_natural_no_zero' => 'El ID de categoría debe ser un número natural mayor que cero.'
        ]
    ];
}
