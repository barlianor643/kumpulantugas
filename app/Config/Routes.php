<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('tugas1', 'Home::tugas1');
$routes->get('tugas2', 'Home::tugas2');
$routes->get('tugas3', 'Home::tugas3');
$routes->get('tugas4', 'Home::tugas4');
$routes->get('tugas-akhir', 'Home::tugasAkhir');
