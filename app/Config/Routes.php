<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

/*
--------------------------------------------------------------------------------
Rutas de las Categorias
--------------------------------------------------------------------------------
*/
// Listado
$routes->get('/categories', 'Category::index');

// Creación
$routes->get('/categories/add', 'Category::createForm');
$routes->post('/categories/add', 'Category::create');

// Edición
$routes->get('categories/edit/(:num)', 'Category::editForm/$1');
$routes->post('categories/edit/(:num)', 'Category::edit/$1');

// Eliminación
$routes->get('categories/delete/(:num)', 'Category::delete/$1');
// Rutas de las Productos




/*
--------------------------------------------------------------------------------
Rutas de los Productos
--------------------------------------------------------------------------------
*/
$routes->get('/products', 'Product::index');

