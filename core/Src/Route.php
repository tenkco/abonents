<?php
namespace Src;

class Route {
    private static array $routes = [];
    private static string $prefix = '';

    public static function setPrefix($value) { self::$prefix = $value; }

    public static function add(string $route, array $action): void {
        self::$routes[$route] = $action;
    }

    public function start(): void
    {
        $path = explode('?', $_SERVER['REQUEST_URI'])[0];
        $path = ltrim(substr($path, strlen(self::$prefix)), '/');

        if (!array_key_exists($path, self::$routes)) {
            http_response_code(404);
            echo '404, страница не найдена';
            return;
        }

        [$class, $action] = self::$routes[$path];
        if (!class_exists($class) || !method_exists($class, $action)) {
            throw new \Error('Контроллер/метод не найден');
        }

        $result = call_user_func([new $class, $action], new Request());
        if ($result !== null) {
            echo $result;
        }
    }

    public function redirect(string $url): void {
        header('Location: ' . self::$prefix . '/' . ltrim($url, '/'));
        exit;
    }

    public function getUrl(string $url): string {
        return self::$prefix . '/' . ltrim($url, '/');
    }
}