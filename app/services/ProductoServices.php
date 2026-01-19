<?php

namespace App\services;

use App\Models\ProductoModel;
use App\Models\CategoriaModel;
use App\Models\UsuarioModel;

class ProductoServices
{
    private ProductoModel $productoModel;
    private CategoriaModel $categoriaModel;
    private UsuarioModel $usuarioModel;

    public function __construct()
    {
        $this->productoModel = new ProductoModel();
        $this->categoriaModel = new CategoriaModel();
        $this->usuarioModel = new UsuarioModel();
    }

    public function findAllProdutos($tipoEstado = null)
    {
        $lista = [];
        if (empty($tipoEstado) && $tipoEstado !== '0') {
            $lista = $this->productoModel->where('estado', 1)->findAll(); //por defecto si el tipo de estado es null se le pone true o 1
        } else {
            $lista = $this->productoModel->where('estado', $tipoEstado)->findAll();
        }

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

    public function crearProducto($data)
    {
        $usuario = $this->usuarioModel->find($data['id_usuario']);
        $categoria = $this->categoriaModel->find($data['id_categoria']);


        if ($usuario == null || $usuario['estado'] == 0) {
            return [
                'success' => false,
                'message' => 'El usuario no existe o está inactivo',
            ];
        }

        if ($categoria == null || $categoria['estado'] == 0) {
            return [
                'success' => false,
                'message' => 'La categoría no existe o está inactiva',
            ];
        }

        $this->productoModel->setValidationRules(
            $this->productoModel->validationRulesCreate
        );

        if (!$this->productoModel->insert($data)) {
            return [
                'success' => false,
                'errors' => $this->productoModel->errors(),
            ];
        }

        $data['id_producto'] = $this->productoModel->getInsertID();

        return [
            'success' => true,
            'data' => $data,
        ];
    }

    public function actualizarProducto($id, $data)
    {
        if ($id == null || $id <= 0) {
            return [
                'success' => false,
                'message' => 'El id no puede ser nulo o negativo'
            ];
        }

        if ($this->productoModel->find($id) == null) {
            return [
                'success' => false,
                'message' => 'El producto no existe'
            ];
        }

        $data['id_producto'] = $id;

        if (!$this->productoModel->save($data)) {
            return [
                'success' => false,
                'errors' => $this->productoModel->errors()
            ];
        }

        return [
            'success' => true,
            'data' => $data,
        ];
    }

    public function eliminarProducto($id)
    {
        if ($id == null || $id <= 0) {
            return [
                'success' => false,
                'errors' => 'El id no puede ser nulo o negativo'
            ];
        }

        $producto = $this->productoModel->find($id);

        if ($producto == null) {
            return [
                'success' => false,
                'errors' => 'El producto no existe'
            ];
        }

        $productoDelete = [
            'id_producto' => $id,
            'estado' => 0,
            'fecha_eliminacion' => date('Y-m-d H:i:s')
        ];

        if (!$this->productoModel->save($productoDelete)) {
            return [
                'success' => false,
                'errors' => $this->productoModel->errors()
            ];
        }

        return [
            'success' => true,
            'message' => 'Producto eliminado correctamente'
        ];
    }

    public function findProductoById($id)
    {
        if ($id == null || $id <= 0) {
            return [
                'success' => false,
                'message' => 'El id no puede ser nulo o negativo'
            ];
        }

        $producto = $this->productoModel->find($id);

        if ($producto == null) {
            return [
                'success' => false,
                'message' => 'El producto no existe'
            ];
        }

        return [
            'success' => true,
            'data' => $producto
        ];
    }

    public function findProductByName($nameProduct): array
    {
        if (empty($nameProduct)) {
            return [
                'success' => false,
                'errors' => 'El nombre del producto esta vacía'
            ];
        }

        $result = $this->productoModel->like('nombre', $nameProduct)->findAll();

        if (!empty($result)) {
            return [
                'success' => true,
                'products' => $result
            ];
        }

        return [
            'success' => false,
            'message' => 'No se encontraron resultados',
            'products' => []
        ];
    }

    public function findProductByCategoria($categoria): array
    {
        if (empty($categoria)) {
            return [
                'success' => false,
                'errors' => 'La categoria no es valida'
            ];
        }

        $productsCategoria = $this->productoModel->where('id_categoria', $categoria)->findAll();

        if (!empty($productsCategoria)) {
            return [
                'success' => true,
                'productosCate' => $productsCategoria
            ];
        }

        return [
            'success' => false,
            'message' => 'No se encontraron resultados',
            'productosCate' => []
        ];
    }
}
