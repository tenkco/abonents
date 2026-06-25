<?php
namespace Model;
use Src\DB;

class Transaction {
    public static function forPhone(int $phoneId): array {
        return DB::fetchAll(
            "SELECT * FROM transactions 
             WHERE phone_id = ? 
             ORDER BY created_at DESC",
            [$phoneId]
        );
    }
}