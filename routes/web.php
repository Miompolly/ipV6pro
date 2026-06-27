<?php
/** @var \App\Core\Router $router */

// Public
$router->get('/',           'HomeController@index');
$router->get('/login',      'AuthController@login');
$router->post('/login',     'AuthController@login');
$router->get('/register',   'AuthController@register');
$router->post('/register',  'AuthController@register');
$router->get('/logout',     'AuthController@logout');

// Dashboard
$router->get('/dashboard',            'DashboardController@index');
$router->get('/dashboard/devices',    'DeviceController@index');
$router->get('/dashboard/analytics',  'DashboardController@analytics');
$router->get('/dashboard/logs',       'DashboardController@logs');

// Devices API
$router->post('/devices',              'DeviceController@store');
$router->post('/devices/{id}/update',  'DeviceController@update');
$router->post('/devices/{id}/delete',  'DeviceController@destroy');

// Commands
$router->post('/commands/execute',    'CommandController@execute');

// JSON API
$router->get('/api/stats',                        'ApiController@stats');
$router->get('/api/charts',                       'ApiController@charts');
$router->get('/api/devices',                      'ApiController@devices');
$router->get('/api/alerts',                       'ApiController@alerts');
$router->post('/api/alerts/{id}/read',            'ApiController@markAlertRead');
$router->post('/api/alerts/read-all',             'ApiController@markAllAlertsRead');
$router->post('/api/discover',                    'ApiController@discover');
$router->post('/api/devices/{id}/push-metrics',   'ApiController@pushMetrics');
