<?php

namespace App\services;

use App\Models\RolModel;
use App\Models\UsuarioModel;
use Exception;

class UsuarioServices
{
    private UsuarioModel $usuario_model;

    public function __construct(UsuarioModel $usuarioModel)
    {
        $this->usuario_model = $usuarioModel;
    }

    public function findAllUsuarios()
    {
        $lista = $this->usuario_model->where('estado', 1)->findAll();

        if (empty($lista)) {
            return [
                'success' => false,
                'lista' => $lista,
            ];
        }
        return [
            'success' => true,
            'data' => $lista,
        ];
    }

    public function create($data)
    {
        $rolModel = new RolModel();
        $rol = $rolModel->find($data['id_rol']);

        if (is_null($rol)) {
            return [
                'success' => false,
                'message' => 'El rol no existe'
            ];
        }

        //aca implementamos las validaciones
        $this->usuario_model->setValidationRules(
            $this->usuario_model->validationRulesCreate
        );


        if (!$this->usuario_model->insert($data)) {
            return [
                'success' => false,
                'errors' => $this->usuario_model->errors(),
            ];
        }

        $data['id'] = $this->usuario_model->getInsertID();

        return [
            'success' => true,
            'data' => $data,
        ];
    }

    public function update($id, $data)
    {
        if ($id == null || $id <= 0) {
            return [
                'success' => false,
                'message' => 'El id no puede ser nulo o negativo'
            ];
        }

        if ($this->usuario_model->find($id) == null) {
            return [
                'success' => false,
                'message' => 'El usuario no existe'
            ];
        }

        $data['id_usuario'] = $id;

        if (!$this->usuario_model->save($data)) {
            return [
                'success' => false,
                'message' => $this->usuario_model->errors()
            ];
        }

        return [
            'success' => true,
            'data' => $data
        ];
    }

    public function findIdUsuario($id)
    {
        $usuario = $this->usuario_model->find($id);

        if ($usuario == null) {
            return [
                'success' => false,
                'message' => 'El usuario no existe'
            ];
        }

        return [
            'success' => true,
            'data' => $usuario
        ];
    }

    public function delete($id)
    {
        $usuario = $this->usuario_model->find($id);

        if ($usuario == null) {
            return [
                'success' => false,
                'message' => 'El usuario no existe'
            ];
        }

        $usuarioDelete = [
            'id_usuario' => $id,
            'estado' => 0,
            'fecha_eliminacion' => date('Y-m-d H:i:s')
        ];

        if (!$this->usuario_model->save($usuarioDelete)) {
            return [
                'success' => false,
                'message' => $this->usuario_model->errors()
            ];
        }

        return [
            'success' => true,
            'message' => 'Usuario eliminado correctamente'
        ];
    }

    public function login($username, $clave)
    {
        $data = $this->usuario_model->usuarioWithRol($username);

        if ($data == null) {
            return [
                'success' => false,
                'message' => 'No se encontro ningún usuario o esta inactivo'
            ];
        }

        if (!password_verify($clave, $data['clave'])) {
            return [
                'success' => false,
                'message' => 'Clave incorrecta'
            ];
        }

        $usuario = [
            'id_usuario' => $data['id_usuario'],
            'correo' => $data['correo'],
            'username' => $data['username'],
            'rol' => $data['nombreRol']
        ];

        return [
            'success' => true,
            'user' => $usuario
        ];
    }

    public function findUserByUsername($username)
    {
        $usuario = $this->usuario_model->asArray()->where('username', $username)->first();

        if (!$usuario) {
            throw new Exception("Usuario no encontrado");
        }

        return $usuario;
    }
}
