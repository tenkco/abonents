<?php
namespace Model;
use Src\DB;

class Client {
    public static function all(): array {
        return DB::fetchAll("SELECT * FROM clients");
    }

    public static function find(int $id): ?array {
        return DB::fetch("SELECT * FROM clients WHERE id = ?", [$id]);
    }

    public static function create(array $data): int {
        return DB::insert('clients', [
            'fio'           => $data['fio'],
            'passport'      => $data['passport'],
            'address'       => $data['address'] ?? '',
            'contact_phone' => $data['contact_phone'] ?? '',
        ]);
    }

    public static function update(int $id, array $data): void {
        DB::update('clients', $data, 'id = ?', [$id]);
    }

    public static function delete(int $id): void {
        DB::query("DELETE FROM clients WHERE id = ?", [$id]);
    }
}