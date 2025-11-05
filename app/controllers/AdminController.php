<?php
// Remplacez Name par le nom du controller
class AdminController{
    public function view(string $method, array $params = []){
        try {
            call_user_func([$this, $method], $params);
        } catch (Error $e) {
            require_once(__DIR__.'/../views/404.php');
            // ou bien la méthode par défaut...
        }
    }

    // Remplacez methodName par le nom d'une méthode
    public function dashboard($params = []){
        
       require_once(__DIR__.'/../views/dashboard.php');
    }

    public function users($params = []) {
        require_once(__DIR__ . "/../views/users.php");
    }
}