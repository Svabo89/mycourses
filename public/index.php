<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('VIEW_PATH', APP_PATH . '/Views');

require APP_PATH . '/autoload.php';
require APP_PATH . '/helpers.php';

$uri = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

$routes = [
    '' => ['App\Controllers\HomeController', 'index'],
    '/hub' => ['App\Controllers\HomeController', 'index'],
    '/signin' => ['App\Controllers\AuthController', 'signinForm'],
    '/signup' => ['App\Controllers\AuthController', 'signupForm'],
    '/signout' => ['App\Controllers\AuthController', 'signout'],
    '/events' => ['App\Controllers\EventController', 'list'],
    '/events/show' => ['App\Controllers\EventController', 'show'],
    '/my-registrations' => ['App\Controllers\EventController', 'myRegistrations'],
    '/admin/dashboard' => ['App\Controllers\AdminController', 'dashboard'],
    '/admin/events' => ['App\Controllers\AdminController', 'events'],
    '/admin/events/create' => ['App\Controllers\AdminController', 'createEvent'],
    '/admin/events/edit' => ['App\Controllers\AdminController', 'editEvent'],
    '/admin/events/delete' => ['App\Controllers\AdminController', 'deleteEvent'],
    '/admin/attendees' => ['App\Controllers\AdminController', 'attendees'],
    '/admin/attendees/remove' => ['App\Controllers\AdminController', 'removeAttendee'],
    '/admin/users' => ['App\Controllers\AdminController', 'users'],
    '/admin/users/create' => ['App\Controllers\AdminController', 'createUser'],
    '/admin/users/edit' => ['App\Controllers\AdminController', 'editUser'],
    '/admin/users/delete' => ['App\Controllers\AdminController', 'deleteUser'],
    '/admin/venues' => ['App\Controllers\AdminController', 'venues'],
    '/admin/venues/create' => ['App\Controllers\AdminController', 'createVenue'],
    '/admin/venues/edit' => ['App\Controllers\AdminController', 'editVenue'],
    '/admin/venues/delete' => ['App\Controllers\AdminController', 'deleteVenue'],
];

if (!array_key_exists($uri, $routes)) {
    http_response_code(404);
    echo "<!DOCTYPE html><html><head><title>404 Not Found</title><style>body{font-family:sans-serif;text-align:center;padding:50px;}h1{color:#F76902;}</style></head><body><h1>404 – Page Not Found</h1><p><a href='/hub'>Return to Home</a></p></body></html>";
    exit;
}

[$controllerClass, $action] = $routes[$uri];
$controller = new $controllerClass();
$controller->$action();
