<?php

declare(strict_types=1);

session_start();

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $relative = substr($class, strlen($prefix));
        $file = dirname(__DIR__) . '/app/' . str_replace('\\', '/', $relative) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

$config = require dirname(__DIR__) . '/config/config.php';

use App\Core\Database;
use App\Core\Security;

try {
    $db = Database::connection($config);
} catch (Throwable $exception) {
    http_response_code(500);
    require dirname(__DIR__) . '/app/Views/errors/database.php';
    exit;
}

$page = (string) ($_GET['page'] ?? 'home');

if (isset($_GET['action'])) {
    $page = (string) $_GET['action'];
}

try {
    switch ($page) {
        case 'home':
            (new App\Controllers\PublicController($db))->home();
            break;
        case 'about':
            (new App\Controllers\PublicController($db))->about();
            break;
        case 'contact':
            (new App\Controllers\PublicController($db))->contact();
            break;
        case 'login':
            (new App\Controllers\AuthController($db))->login();
            break;
        case 'register':
            (new App\Controllers\AuthController($db))->register();
            break;
        case 'logout':
            (new App\Controllers\AuthController($db))->logout();
            break;
        case 'dashboard':
            Security::requireLogin();
            (new App\Controllers\DashboardController($db))->index();
            break;
        case 'account':
            Security::requireLogin();
            (new App\Controllers\AccountController($db))->index();
            break;
        case 'reports':
            Security::requireLogin();
            (new App\Controllers\ReportController($db))->index();
            break;
        case 'products':
            Security::requireLogin();
            (new App\Controllers\ProductController($db))->index();
            break;
        case 'product-store':
            Security::requireAdmin();
            (new App\Controllers\ProductController($db))->store();
            break;
        case 'suppliers':
            Security::requireLogin();
            (new App\Controllers\SupplierController($db))->index();
            break;
        case 'supplier-store':
            Security::requireAdmin();
            (new App\Controllers\SupplierController($db))->store();
            break;
        case 'movements':
            Security::requireLogin();
            (new App\Controllers\StockController($db))->index();
            break;
        case 'movement-edit':
            Security::requireLogin();
            (new App\Controllers\StockController($db))->edit();
            break;
        case 'movement-store':
            Security::requireLogin();
            (new App\Controllers\StockController($db))->store();
            break;
        case 'movement-update':
            Security::requireLogin();
            (new App\Controllers\StockController($db))->update();
            break;
        case 'movement-delete':
            Security::requireLogin();
            (new App\Controllers\StockController($db))->delete();
            break;
        case 'api-products':
            Security::requireLogin();
            (new App\Controllers\ApiController($db))->products();
            break;
        default:
            http_response_code(404);
            require dirname(__DIR__) . '/app/Views/errors/404.php';
    }
} catch (Throwable $exception) {
    $_SESSION['flash_error'] = 'An unexpected error occurred. Please try again.';
    http_response_code(500);
    require dirname(__DIR__) . '/app/Views/errors/database.php';
}
