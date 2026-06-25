<?php
namespace Middleware;
use Src\{Session, Route};

class AuthMiddleware {
    public static function check(): void {
        if (!Session::get('user_id')) {
            (new Route())->redirect('login');
        }
    }
    public static function role(string $role): void {
        self::check();
        if (Session::get('role') !== $role) {
            http_response_code(403);
            echo 'Доступ запрещён';
            exit;
        }
    }
}