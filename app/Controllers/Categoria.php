<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use App\Services\CategoriaServices;

class Categoria extends ResourceController
{
    protected $format = 'json';
    protected CategoriaServices $categoriaServices;

    public function __construct()
    {
        $this->categoriaServices = new CategoriaServices();
    }
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $listaCategorias = $this->categoriaServices->findAllCategorias();
        if (!$listaCategorias['success']) {
            return $this->respondNoContent();
        }

        return $this->respond([
            'listCategorias' => $listaCategorias['data'],
            'message' => 'Categorias encontradas'
        ]);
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
        //
    }


    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        $data = $this->request->getJSON(true);

        $resultado = $this->categoriaServices->crearCategoria($data);

        if (!$resultado['success']) {
            return $this->respond(
                [
                    $resultado
                ],
                422
            );
        }

        return $this->respondCreated(
            [
                'data' => $resultado['data'],
                'message' => 'Categoria creada con exito'
            ]
        );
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
