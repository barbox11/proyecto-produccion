<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Página principal → carga Home::index
$routes->get('/', 'Home::index');

// Ruta /inicio → también carga Home::index
$routes->get('inicio', 'Home::index');

// IMPORTANTE: Las rutas más específicas van PRIMERO

// Ruta /productos → carga Productos::index (DEBE IR PRIMERO)
$routes->get('productos', 'Productos::index');

// Ruta para buscar por nombre (ej: /productos/buscar/jade)
$routes->get('productos/buscar/(:any)', 'Productos::buscar/$1');

// Ruta para detalle por SKU (ej: /productos/PLT-003)
$routes->get('productos/detalle/(:segment)', 'Productos::detalle/$1');
