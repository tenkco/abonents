<?php
namespace Src;

class Request {
    protected array $body;
    public string $method;

    public function __construct() {
        $this->body = $_REQUEST;
        $this->method = $_SERVER['REQUEST_METHOD'];
    }

    public function all(): array { return $this->body; }
    public function get($field) { return $this->body[$field] ?? null; }
    public function set($field, $value): void { $this->body[$field] = $value; }

    public function __get($key) {
        if (array_key_exists($key, $this->body)) return $this->body[$key];
        return null;
    }
}