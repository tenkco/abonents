<?php
const DIR_CONFIG = '/../config';

spl_autoload_register(function ($className) {
    $paths = include __DIR__ . DIR_CONFIG . '/path.php';
    $className = str_replace('\\', '/', $className);

    foreach (['app', 'core'] as $dir) {
        $file = $_SERVER['DOCUMENT_ROOT'] . "/{$paths['root']}/$dir/$className.php";
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

function getConfigs(string $path = DIR_CONFIG): array {
    $settings = [];
    foreach (scandir(__DIR__ . $path) as $file) {
        $name = explode('.', $file)[0];
        if (!empty($name)) {
            $settings[$name] = include __DIR__ . "$path/$file";
        }
    }
    return $settings;
}

$settings = new Src\Settings(getConfigs());

if (class_exists('Src\DB')) {
    Src\DB::connect($settings->getDbSetting());
}

require_once __DIR__ . '/../routes/web.php';

global $app;
$app = new Src\Application($settings);

return $app;