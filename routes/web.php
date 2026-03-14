<?php

/** @var \Laravel\Lumen\Routing\Router $router */

$router->get('/', function () use ($router) {
    return $router->app->version();
});

// API Gateway routes for Site1
$router->group(['prefix' => 'api'], function () use ($router) {
    $router->get('/users1', 'User1Controller@index');        // get all users from Site1
    $router->post('/users1', 'User1Controller@add');         // create new user in Site1
    $router->get('/users1/{id}', 'User1Controller@show');    // get user by id from Site1
    $router->put('/users1/{id}', 'User1Controller@update');  // update user in Site1
    $router->patch('/users1/{id}', 'User1Controller@update'); // partial update in Site1
    $router->delete('/users1/{id}', 'User1Controller@delete'); // delete user from Site1
});

// API Gateway routes for Site2
$router->group(['prefix' => 'api'], function () use ($router) {
    $router->get('/users2', 'User2Controller@index');        // get all users from Site2
    $router->post('/users2', 'User2Controller@add');         // create new user in Site2
    $router->get('/users2/{id}', 'User2Controller@show');    // get user by id from Site2
    $router->put('/users2/{id}', 'User2Controller@update');  // update user in Site2
    $router->patch('/users2/{id}', 'User2Controller@update'); // partial update in Site2
    $router->delete('/users2/{id}', 'User2Controller@delete'); // delete user from Site2
});