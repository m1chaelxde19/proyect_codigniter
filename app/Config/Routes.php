<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

//ROL ADMINISTRADOR
$routes->group('admin', ['filter' => 'auth:ADMIN'], function ($routes) {
    //USUARIOS
    $routes->get('usuarios', 'Usuario::index');
    $routes->get('usuarios/(:num)', 'Usuario::show/$1');
    $routes->post('usuarios', 'Usuario::create');
    $routes->put('usuarios/update/(:num)', 'Usuario::update/$1');
    $routes->delete('usuarios/delete/(:num)', 'Usuario::delete/$1');

    //PRODUCTOS
    $routes->post('productos', 'Producto::create');
    $routes->put('productos/update/(:num)', 'Producto::update/$1');
    $routes->delete('productos/delete/(:num)', 'Producto::delete/$1');

    //CATEGORIAS
    $routes->post('categorias', 'Categoria::create');

    //ROL
    $routes->get('rolID/(:num)', 'Rol::show/$1');
});

//RUTAS LIBRES
$routes->group('auth', function ($routes) {
    $routes->post('login', 'Usuario::login');
});

$routes->group('content', ['filter' => 'auth:ADMIN,VENDEDOR'], function ($routes) {
    //PRODUCTOS
    $routes->get('productos/searchByName', 'Producto::productByName');
    $routes->get('productos/searchByCategoria', 'Producto::productByCategoria');
    $routes->get('productos/producto/(:num)', 'Producto::show/$1');
    $routes->get('productos/(:num)', 'Producto::index/$1');
    $routes->get('categorias', 'Categoria::index');
});

// 1. Primero las rutas exactas (estáticas)
//$routes->get('/productos/searchByName', 'Producto::productByName');
//$routes->get('/productos/searchByCategoria', 'Producto::productByCategoria');

// 2. Luego las rutas con patrones específicos (números)


// 3. Al FINAL la ruta genérica (la que atrapa todo lo demás)


// Rutas de escritura (estas no chocan con GET, pero mantenlas ordenadas)

//Rutas categoria

/*
$routes->group('rol', function ($routes) {
    $routes->get('rolID/(:num)', 'Rol::show/$1');
});
*/
