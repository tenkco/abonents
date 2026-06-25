<?php
namespace Model;
use Src\DB;

class Phone {
    public static function byClient(int $clientId): array {
        return DB::fetchAll("SELECT * FROM phones WHERE client_id = ?", [$clientId]);
    }

    public static function find(int $id): ?array {
        return DB::fetch("SELECT * FROM phones WHERE id = ?", [$id]);
    }

    public static function all(): array {
        return DB::fetchAll("
            SELECT p.*, c.fio 
            FROM phones p 
            LEFT JOIN clients c ON c.id = p.client_id
            ORDER BY p.id DESC
        ");
    }

    public static function create(array $data): int {
        return DB::insert('phones', [
            'number'    => $data['number'],
            'client_id' => $data['client_id'],
            'balance'   => $data['balance'] ?? 0,
            'status'    => $data['status'] ?? 'active',
        ]);
    }

    public static function updateBalance(int $id, float $delta, string $type, string $desc): void {
        DB::query("UPDATE phones SET balance = balance + ? WHERE id = ?", [$delta, $id]);
        DB::insert('transactions', [
            'phone_id'    => $id,
            'amount'      => $delta,
            'type'        => $type,
            'description' => $desc,
        ]);
    }
}