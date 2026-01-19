<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table      = 'usuario';
    protected $primaryKey = 'id_usuario';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'id_usuario',
        'username',
        'correo',
        'clave',
        'estado',
        'fecha_creacion',
        'fecha_eliminacion',
        'id_rol'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    /*
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'fecha_creacion';
    */
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (!isset($data['data']['clave'])) {
            return $data;
        }

        $data['data']['clave'] = password_hash(
            $data['data']['clave'],
            PASSWORD_DEFAULT
        );

        return $data;
    }

    // Validation
    protected $cleanValidationRules = true;

    //validacione basicas
    protected $validationRules      = [
        'id_usuario' => 'permit_empty|is_natural_no_zero',
        'username' => "required|min_length[3]|max_length[20]|regex_match[/^[a-zA-Z0-9_]{3,20}$/]|is_unique[usuario.username,id_usuario,{id_usuario}]",
        'correo' => "required|max_length[200]|valid_email|is_unique[usuario.username,id_usuario,{id_usuario}]",
        'clave' => 'required|min_length[8]|regex_match[^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$]',
        'estado' => 'required|is_natural'
    ];

    //validaciones para la creacion de un usuario
    protected $validationRulesCreate     = [
        'username' => 'required|min_length[3]|regex_match[/^[a-zA-Z0-9_]{3,20}$/]|is_unique[usuario.username]',
        'correo' => 'required|max_length[200]|valid_email|is_unique[usuario.correo]',
        'clave' => 'required|min_length[8]|regex_match[^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$]',
        'id_rol' => 'required|is_natural_no_zero'
    ];

    protected $validationMessages   = [
        'username' => [
            'required' => 'El username es requerido',
            'min_legth' => 'El nombre de usuario debe tener al menos 3 caracteres',
            'regex_match' => 'El nombre de usuario no debe contener caracteres especiales',
            'is_unique' => 'Este nombre usuario ya existe'
        ],
        'correo' => [
            'required' => 'El correo es requerido',
            'max_length' => 'El correo solo debe tener 200 de longitud',
            'valid_email' => 'El correo solo debe tener un formato valido',
            'is_unique' => 'Este correo ya existe'
        ],
        'clave' => [
            'required' => 'La contraseña es requerida',
            'min_length' => 'La contraseña debe tener minimo 8 caracteres',
            'regex_match' => 'La contraseña debe tener minimo 8 caracteres, al menos una letra y un número',
            'is_unique' => 'Este correo ya existe'
        ],
        'estado' => ['requerid' => 'El estado es requerido', 'is_natural' => 'el estado debe ser un numero positivo'],
        'id_rol' => ['is_natural_no_zero' => 'El id del rol solo debe ser un numero natural y no negativo']
    ];

    public function usuarioWithRol($username)
    {
        return $this->select('id_usuario,username,correo,clave,rol.nombre_rol as nombreRol')
            ->join('rol', 'rol.id_rol = usuario.id_rol')
            ->where('usuario.username', $username)
            ->where('estado', 1)->first();
    }
}
