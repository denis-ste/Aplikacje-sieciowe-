<?php
declare(strict_types=1);

require __DIR__ . '/controllers/OrderController.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$controller = new OrderController();

if ($method === 'POST') {
    $controller->submit($_POST);
} else {
    $controller->form();
}
