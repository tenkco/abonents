<?php
namespace Middleware;

use Src\Session;
use Src\Route;

class RoleMiddleware
{
    /**
     * Проверка роли пользователя
     * @param string $role Требуемая роль ('admin' или 'client')
     */
    public static function check(string $role): void
    {
        AuthMiddleware::check();

        $userRole = Session::get('role');

        if ($userRole !== $role) {
            http_response_code(403);
            echo '<h1>Доступ запрещён</h1>';
            echo '<p>У вас недостаточно прав для просмотра этой страницы.</p>';
            echo '<a href="' . (new Route())->getUrl('/') . '">На главную</a>';
            exit;
        }
    }
}