<?php

namespace App\services;

use App\Models\CategoriaModel;

class CategoriaServices
{
    private CategoriaModel $categoriaModel;

    public function __construct()
    {
        $this->categoriaModel = new CategoriaModel();
    }

    public function findAllCategorias()
    {
        $lista = $this->categoriaModel->where('estado', 1)->findAll();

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

    public function crearCategoria($data)
    {

        $this->categoriaModel->setValidationRules(
            $this->categoriaModel->validationRulesCreate
        );

        if (!$this->categoriaModel->insert($data)) {
            return [
                'success' => false,
                'errors' => $this->categoriaModel->errors(),
            ];
        }

        $data['id'] = $this->categoriaModel->getInsertID();

        return [
            'success' => true,
            'data' => $data,
        ];
    }

    public function actualizarCategoria($id, $data)
    {
        if ($id == null || $id <= 0) {
            return [
                'success' => false,
                'message' => 'El id no puede ser nulo o negativo'
            ];
        }

        $data['id_categoria'] = $id;

        if (!$this->categoriaModel->save($data)) {
            return [
                'success' => false,
                'message' => $this->categoriaModel->errors(),
            ];
        }

        return [
            'success' => true,
            'data' => $data,
        ];
    }

    public function eliminarCategoria($id)
    {
        if ($id == null || $id <= 0) {
            return [
                'success' => false,
                'message' => 'El id no puede ser nulo o negativo'
            ];
        }

        $categoriaDelete = [
            'id_categoria' => $id,
            'estado' => 0,
            'fecha_eliminacion' => date('Y-m-d H:i:s')
        ];

        if (!$this->categoriaModel->save($categoriaDelete)) {
            return [
                'success' => false,
                'message' => $this->categoriaModel->errors(),
            ];
        }

        return [
            'success' => true,
            'message' => 'Categoría eliminada correctamente',
        ];
    }
}
