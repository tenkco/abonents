<?php
namespace Model;
use Src\DB;

class User {
    public static function findByLogin(string $login): ?array {
        return DB::fetch("SELECT * FROM users WHERE login = ?", [$login]);
    }

    public static function findById(int $id): ?array {
        return DB::fetch("SELECT * FROM users WHERE id = ?", [$id]);
    }

    public static function create(array $data): int {
        $data['password'] = md5($data['password']);
        return DB::insert('users', $data);
    }

    public static function checkPassword(string $plain, string $hash): bool {
        return md5($plain) === $hash;
    }
}