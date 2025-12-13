<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Página principal
$routes->get('/', 'Home::index');
$routes->get('inicio', 'Home::index');

// --- RUTAS DE PRODUCTOS ---

// 1. Listado principal
$routes->get('productos', 'Productos::index');

// 2. Buscador
$routes->get('productos/buscar/(:any)', 'Productos::buscar/$1');

// 3. Detalle por SKU
$routes->get('productos/detalle/(:segment)', 'Productos::detalle/$1');

// 4. Cambiar estado
$routes->get('productos/estado/(:segment)/(:segment)', 'Productos::cambiarEstado/$1/$2');

// 5. Ruta para filtrar por estado (activo/inactivo)
$routes->get('productos/filtrar/(:segment)', 'Productos::filtrar/$1');