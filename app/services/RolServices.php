<?php

namespace App\services;

use App\Models\RolModel;
use Exception;

class RolServices
{
    private RolModel $rol_Model;

    public function __construct(RolModel $rolmodel)
    {
        $this->rol_Model = $rolmodel;
    }

    public function findByRolID(?int $rol = null): array
    {
        if ($rol === null || $rol <= 0) {
            throw new \InvalidArgumentException("El id de rol es invalido");
        }

        $rol = $this->rol_Model->find($rol);

        if (is_null($rol)) {
            return [
                'success' => false,
                'rol' =>  sprintf("No existe el rol con el ID: %d", $rol)
            ];
        }

        return [
            'success' => true,
            'rol' =>  $rol
        ];
    }
}
