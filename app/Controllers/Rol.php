<?php

namespace App\Controllers;

use App\Models\RolModel;
use App\services\RolServices;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class Rol extends ResourceController
{
    protected $format = 'json';
    private RolServices $rol_service;

    public function __construct()
    {
        $this->rol_service = new RolServices(new RolModel());
    }
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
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
        try {
            $result = $this->rol_service->findByRolID($id);

            if (!$result['success']) {
                return $this->failNotFound('Rol no encontrado');
            }

            return $this->respond($result);
        } catch (\InvalidArgumentException $ex) {
            return $this->failValidationErrors($ex->getMessage());
        } catch (\Throwable $th) {
            return $this->failServerError("Error interno del servidor");
        }
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create() {}

    /**
     * Add or update a model resource, from "posted" properties.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function update($id = null)
    {
        //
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
        //
    }
}
