<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Milan\KpIntershipTask\Container\Container;
use Milan\KpIntershipTask\Http\Request;
use Milan\KpIntershipTask\Http\Response;
use Milan\KpIntershipTask\Service\RegisterUserService;

$bindings = require __DIR__ . '/../container-bindings.php';
$container = new Container($bindings);

//request object captures params and ip address in its constructor
$request = new Request();
$data = $request->all();
$ipAddress = $request->getIpAddress();

try {
    $registerService = $container->get(RegisterUserService::class);
    $result = $registerService->register($data, $ipAddress);

    $response = new Response();
    if ($result['success']) {
        $response->json($result, 201);
    } else {
        $response->json($result, 400);
    }
} catch (Exception $e) {
    error_log($e->getMessage() . "\n" . $e->getTraceAsString());
    $response = new Response();
    $response->json(['success' => false, 'error' => 'internal_server_error', 'message' => $e->getMessage()], 500);
}
