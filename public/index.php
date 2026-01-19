<?php
session_start();

// Include the database connection and Blade autoloader
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../db.php';

use Jenssegers\Blade\Blade;
use Tusha\Wsp8\Controllers\StudentController;

// Set up Blade templating engine
$views = __DIR__ . '/../app/views';
$cache = __DIR__ . '/../cache/views';
$blade = new Blade($views, $cache);

// Initialize the controller
$controller = new StudentController($pdo, $blade);

// Get the requested page from URL parameters
$page = $_GET['page'] ?? 'students';
$id = $_GET['id'] ?? null;

// Simple routing system
try {
    switch ($page) {
        case 'students':
            echo $controller->index();
            break;

        case 'create':
            echo $controller->create();
            break;

        case 'store':
            $controller->store();
            break;

        case 'edit':
            if (!$id) {
                $_SESSION['error'] = 'Student ID is required!';
                header('Location: index.php?page=students');
                exit;
            }
            echo $controller->edit($id);
            break;

        case 'update':
            if (!$id) {
                $_SESSION['error'] = 'Student ID is required!';
                header('Location: index.php?page=students');
                exit;
            }
            $controller->update($id);
            break;

        case 'delete':
            if (!$id) {
                $_SESSION['error'] = 'Student ID is required!';
                header('Location: index.php?page=students');
                exit;
            }
            $controller->delete($id);
            break;

        default:
            header('Location: index.php?page=students');
            exit;
    }
} catch (\Exception $e) {
    die("An error occurred: " . $e->getMessage());
}
?>