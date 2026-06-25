<?php
namespace Src;

class View {
    private string $view = '';
    private array $data = [];
    private string $layout = '/layouts/main.php';

    public function __construct(string $view = '', array $data = []) {
        $this->view = $view;
        $this->data = $data;
    }

    private function getRoot(): string {
        global $app;
        return $_SERVER['DOCUMENT_ROOT']
            . $app->settings->getRootPath()
            . $app->settings->getViewsPath();
    }

    public function render(string $view = '', array $data = []): string {
        global $app;

        $view = str_replace('.', '/', $view);
        $path = $this->getRoot() . "/$view.php";
        $layoutPath = $this->getRoot() . $this->layout;

        if (!file_exists($path) || !file_exists($layoutPath)) {
            throw new \Exception("Шаблон не найден: $view");
        }
        $data['app'] = $app;
        extract($data, EXTR_OVERWRITE);
        ob_start();
        require $path;
        $content = ob_get_clean();

        ob_start();
        require $layoutPath;
        return ob_get_clean();
    }

    public function __toString(): string {
        return $this->render($this->view, $this->data);
    }
}