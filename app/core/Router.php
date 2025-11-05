<?php
require_once(__DIR__ . "/../controllers/ProductController.php");
require_once(__DIR__ . "/../controllers/HomeController.php");
require_once(__DIR__ . "/../controllers/NotFoundController.php");
require_once(__DIR__ . "/../controllers/AdminController.php");
require_once(__DIR__ . "/../controllers/UserController.php");

class Router {
    public static function getController(string $controllerName) {
        switch ($controllerName) {
            // Route /product
            case 'product' :
                return new ProductController();
            // Route /home
            case '' :
                return new HomeController();
            case 'admin':
                return new AdminController();
            case 'user':
                return new UserController();
            default:
                return new notFoundController();
        }
    }
}