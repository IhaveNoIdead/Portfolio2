<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Portfolio::index');


$routes->get('about', 'Portfolio::about');
$routes->get('portfolio/models', 'Portfolio::models');
$routes->get('portfolio/videos', 'Portfolio::videos');
$routes->get('portfolio/images', 'Portfolio::images');
$routes->get('portfolio/animations', 'Portfolio::animations');
$routes->get('portfolio/games', 'Portfolio::games');
