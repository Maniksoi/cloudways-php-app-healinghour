<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../app/Router.php';
require_once __DIR__ . '/../app/Controllers/HomeController.php';

$router = new Router();

$router->get('/', function () {
    HomeController::index();
});

$router->get('/db-test', function () {
    HomeController::dbTest();
});


$router->post('/webhooks/hubspot', function () {
    require_once __DIR__ . '/../app/Webhooks/HubSpot.php';
    (new HubSpotWebhookHandler())->handle();
});

$router->dispatch();
