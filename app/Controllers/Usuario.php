<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use App\services\UsuarioServices;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class Usuario extends ResourceController
{
    protected $format = 'json';
    protected UsuarioServices $usuario_services;

    public function __construct()
    {
        $this->usuario_services = new UsuarioServices(new UsuarioModel());
    }
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $listaUsuarios = $this->usuario_services->findAllUsuarios();

        if (!$listaUsuarios['success']) {
            return $this->respondNoContent();
        }

        return $this->respond([
            'usuarios' => $listaUsuarios,
            'messange' => 'Usuarios encontrados'
        ]);
        //
    }

    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
        $usuario = $this->usuario_services->findIdUsuario($id);

        if (!$usuario['success']) {
            return $this->failNotFound('Usuario no encontrado');
        }

        return $this->respond([
            'data' => $usuario['data'],
            'message' => 'Usuario encontrado'
        ]);
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        $data = $this->request->getJSON(true);

        try {
            $resultado = $this->usuario_services->create($data);

            if (!$resultado['success']) {
                return $this->respond($resultado, 422);
            }

            return $this->respondCreated([
                'message' => 'Usuario creado',
                'usuario' => $resultado['data'],
            ]);
        } catch (\Throwable $th) {
            return $this->failServerError("Error interno del servidor");
        }
    }

    /**
     * Add or update a model resource, from "posted" properties.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        $resultado = $this->usuario_services->update($id, $data);

        if (!$resultado['success']) {
            return $this->respond($resultado, 422);
        }

        return $this->respond([
            'message' => 'Usuario actualizado',
            'data' => $resultado['data'],
        ]);
    }

    /**
     * Delete the designated resource object from the model.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function delete($id = null)
    {
        $resultado = $this->usuario_services->delete($id);

        if (!$resultado['success']) {
            return $this->respond($resultado, 422);
        }

        return $this->respond([
            'message' => 'Usuario eliminado',
        ]);
    }

    public function login()
    {
        $data = $this->request->getJSON(true);
        $resultado = $this->usuario_services->login($data['username'], $data['clave']);

        if (!$resultado['success']) {
            return $this->respond($resultado, 422);
        }

        $token = service('JWT')->generarToken($resultado['user']);

        return $this->respond([
            'message' => 'Login exitoso',
            'token' => $token
        ]);
    }
}
