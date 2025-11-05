<?php
class UserController
{
    public function view(string $method, array $params = [])
    {
        try {
            call_user_func([$this, $method], $params);
        } catch (Error $e) {
            require_once(__DIR__ . '/../views/404.php');
            // ou bien la méthode par défaut...
        }
    }

    public function profile($params = [])
    {
        require_once(__DIR__ . '/../views/profile.php');
    }

    public function settings ($params = []) {
        require_once(__DIR__ . '/../views/settings.php');

    }
}