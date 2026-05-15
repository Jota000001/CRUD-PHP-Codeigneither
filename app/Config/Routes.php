<?php

namespace Config;

$routes = Services::routes();

// Configuración básica
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Productos');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);  // Cambiar a FALSE para usar rutas explícitas

// Rutas explícitas (necesarias)
$routes->get('/', 'Productos::index');
$routes->post('guardar', 'Productos::guardar');
$routes->get('reponer/(:num)/(:num)', 'Productos::reponer/$1/$2');
$routes->get('vender/(:num)/(:num)', 'Productos::vender/$1/$2');
$routes->get('eliminar/(:num)', 'Productos::eliminar/$1');