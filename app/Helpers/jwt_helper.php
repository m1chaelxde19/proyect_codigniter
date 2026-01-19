<?php

//funcion para obtener el token desde la cabezera de la solicitud que 
//se esta haciendo hacia cualquier enpoint

use App\Models\UsuarioModel;
use App\services\UsuarioServices;
use Config\Services;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function getJWTFromRequest($authenticationHeader)
{
    if (is_null($authenticationHeader)) {
        throw new Exception('TToken de autenticación no proporcionado');
    }

    return str_replace('Bearer ', '', $authenticationHeader);
}

//funcion para validar el token desde la encabezera que va a estar viendo
function validateJWTFromRequest($encodedToken)
{
    $key = Services::getSecretKey();
    $decodedToken = JWT::decode($encodedToken, new Key($key, 'HS256'));

    $userService = new UsuarioServices(new UsuarioModel());
    $userService->findIdUsuario($decodedToken->sub);
}

//funcion para firmar el tokens
function getSignetJWTForUser(array $usuario)
{
    $fechaEmitidaToken = time();
    $tiempoVidaToken = getenv('JWT_TIME_TO_LIVE');
    $expiracionToken = $fechaEmitidaToken + $tiempoVidaToken;
    $payload = [
        'sub' => $usuario['id_usuario'],
        'iat' => $fechaEmitidaToken,
        'exp' => $expiracionToken,
        'data' => $usuario
    ];

    $jwt = JWT::encode($payload, Services::getSecretKey(), 'HS256');

    return $jwt;
}
