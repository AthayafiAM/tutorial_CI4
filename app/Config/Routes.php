<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/home', 'Home::index'); 

// 1. Route /berita ke controller
$routes->get('berita', 'BeritaController::index');

// 2. Route /berita/details/ ke controller
$routes->get('berita/details/(:any)', 'BeritaController::details/$1');

// Route untuk mahasiswa
$routes->get('mahasiswa', 'MahasiswaController::index');
$routes->get('/mahasiswa/create', 'MahasiswaController::create');
$routes->post('/mahasiswa/store', 'MahasiswaController::store');

$routes->get('/articles', 'ArticleController::index');
$routes->get('/article/(:num)', 'ArticleController::detail/$1');

// Categories
$routes->get('/categories', 'CategoryController::index');
$routes->get('/categories/create', 'CategoryController::create');
$routes->post('/categories/store', 'CategoryController::store');

// Articles
$routes->get('/articles/create', 'ArticleController::create');
$routes->post('/articles/store', 'ArticleController::store');