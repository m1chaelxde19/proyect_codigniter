<?php

namespace App\Controllers;

use App\Services\ProductoServices;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class Producto extends ResourceController
{
    protected $format = 'json';
    protected ProductoServices $productoServices;

    public function __construct()
    {
        $this->productoServices = new ProductoServices();
    }
    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index($tipoEstado = null)
    {
        $response = $this->productoServices->findAllProdutos($tipoEstado);

        if (!$response['success']) {
            return $this->respondNoContent();
        }

        return $this->respond(['productos' => $response['data']]);
    }

    public function productByName()
    {
        $nombre = $this->request->getGet('nameProduct');

        $results = $this->productoServices->findProductByName($nombre);

        if (!$results['success']) {
            $codigoStatus = isset($results['errors']) ? 400 : 404;
            return $this->respond($results, $codigoStatus);
        }

        return $this->respond($results);
    }

    public function productByCategoria()
    {
        $categoria = $this->request->getGet('categoria');
        $results = $this->productoServices->findProductByCategoria($categoria);

        if (!$results['success']) {
            return $this->respond($results, 400);
        }

        if (!$results['productosCate']) {
            return $this->respond($results, 204);
        }

        return $this->respond($results);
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
        $producto = $this->productoServices->findProductoById($id);
        if (!$producto['success']) {
            return $this->failNotFound('Producto no encontrado');
        }

        return $this->respond([
            'data' => $producto['data'],
            'message' => 'Producto encontrado'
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

        $response = $this->productoServices->crearProducto($data);

        if (!$response['success']) {
            return $this->respond($response, 422);
        }

        return $this->respondCreated([
            'productoCreado' => $response['data'],
            'message' => 'Producto creado con exito'
        ]);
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

        $response = $this->productoServices->actualizarProducto($id, $data);

        if (!$response['success']) {
            return $this->respond($response, 422);
        }

        return $this->respond([
            'producto' => $response['data'],
            'message' => 'Producto actualizado con exito'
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
        $response = $this->productoServices->eliminarProducto($id);

        if (!$response['success']) {
            return $this->respond($response, 422);
        }

        return $this->respond([
            'exito' => $response['success']
        ]);
    }
}
