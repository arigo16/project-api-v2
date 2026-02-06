<?php

/** @var \Laravel\Lumen\Routing\Router $router */

// php -S localhost:8000 -t public

// 00 Success
// 01 Failed
// 02 Not Found Data

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});
