<?php

session_start();

require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../app/core/Database.php';
require __DIR__ . '/../app/core/helpers.php';
require __DIR__ . '/../app/models/User.php';
require __DIR__ . '/../app/models/Category.php';
require __DIR__ . '/../app/models/Car.php';
require __DIR__ . '/../app/models/Booking.php';
require __DIR__ . '/../app/controllers/AuthController.php';
require __DIR__ . '/../app/controllers/HomeController.php';
require __DIR__ . '/../app/controllers/CarController.php';
require __DIR__ . '/../app/controllers/BookingController.php';
require __DIR__ . '/../app/controllers/AdminController.php';

$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$base = trim(parse_url(BASE_URL, PHP_URL_PATH), '/');
if ($base !== '' && str_starts_with($path, $base)) {
    $path = trim(substr($path, strlen($base)), '/');
}
$method = $_SERVER['REQUEST_METHOD'];

try {
    match (true) {
        $path === '' => (new HomeController())->index(),
        $path === 'cars' => (new CarController())->catalog(),
        preg_match('/^cars\/(\d+)$/', $path, $m) === 1 => (new CarController())->show((int)$m[1]),
        $path === 'login' && $method === 'GET' => (new AuthController())->loginForm(),
        $path === 'login' && $method === 'POST' => (new AuthController())->login(),
        $path === 'register' && $method === 'GET' => (new AuthController())->registerForm(),
        $path === 'register' && $method === 'POST' => (new AuthController())->register(),
        $path === 'logout' => (new AuthController())->logout(),
        $path === 'booking' && $method === 'GET' => (new BookingController())->form(),
        $path === 'booking' && $method === 'POST' => (new BookingController())->store(),
        $path === 'dashboard' => (new BookingController())->dashboard(),
        $path === 'admin' => (new AdminController())->dashboard(),
        $path === 'admin/cars' && $method === 'GET' => (new AdminController())->cars(),
        $path === 'admin/cars/save' && $method === 'POST' => (new AdminController())->saveCar(),
        $path === 'admin/cars/delete' && $method === 'POST' => (new AdminController())->deleteCar(),
        $path === 'admin/categories' && $method === 'GET' => (new AdminController())->categories(),
        $path === 'admin/categories/save' && $method === 'POST' => (new AdminController())->saveCategory(),
        $path === 'admin/categories/delete' && $method === 'POST' => (new AdminController())->deleteCategory(),
        $path === 'admin/bookings' => (new AdminController())->bookings(),
        $path === 'admin/bookings/status' && $method === 'POST' => (new AdminController())->bookingStatus(),
        $path === 'admin/users' && $method === 'GET' => (new AdminController())->users(),
        $path === 'admin/users/admin' && $method === 'POST' => (new AdminController())->createAdmin(),
        $path === 'admin/users/role' && $method === 'POST' => (new AdminController())->updateRole(),
        default => (function () {
            http_response_code(404);
            view('home/not_found', ['title' => 'Страница не найдена']);
        })(),
    };
} catch (PDOException $exception) {
    http_response_code(500);
    view('home/error', ['title' => 'Ошибка базы данных']);
}

