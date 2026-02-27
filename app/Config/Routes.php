<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'VendingController::index');
$routes->get('/vending', 'VendingController::index');

// ---- Product Routes ----
$routes->get('/vending/getProducts',   'VendingController::getProducts');
$routes->post('/vending/addProduct',   'VendingController::addProduct');
$routes->post('/vending/updateProduct','VendingController::updateProduct');
$routes->post('/vending/deleteProduct','VendingController::deleteProduct');

// ---- Cart Routes ----
$routes->get('/vending/getCart',           'VendingController::getCart');
$routes->post('/vending/addToCart',        'VendingController::addToCart');
$routes->post('/vending/updateQty',        'VendingController::updateQty');
$routes->post('/vending/removeFromCart',   'VendingController::removeFromCart');
$routes->post('/vending/checkout',         'VendingController::checkout');
