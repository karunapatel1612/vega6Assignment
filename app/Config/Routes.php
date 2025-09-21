<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::login');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::login');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::register');
$routes->get('posts', 'PostController::index', ['filter' => 'jwt-auth']);
$routes->post('posts', 'PostController::create', ['filter' => 'jwt-auth']);
$routes->post('logout', 'AuthController::logout');
$routes->get('create', 'PostController::create');
$routes->get('edit/(:segment)', 'PostController::edit/$1');
$routes->post('posts/(:num)', 'PostController::update/$1', ['filter' => 'jwt-auth']);
$routes->delete('posts/(:num)', 'PostController::delete/$1', ['filter' => 'jwt-auth']);
$routes->get('media/search', 'MediaController::search');
$routes->get('post/(:segment)', 'PostController::show/$1');
$routes->get('posts/search', 'PostController::search', ['filter' => 'jwt-auth']);

