<?php
namespace Model;
use Src\DB;

class Service {
    public static function all(): array {
        return DB::fetchAll("SELECT * FROM services ORDER BY id DESC");
    }

    public static function find(int $id): ?array {
        return DB::fetch("SELECT * FROM services WHERE id = ?", [$id]);
    }

    public static function create(array $data): int {
        return DB::insert('services', [
            'name'        => $data['name'],
            'price'       => $data['price'],
            'description' => $data['description'] ?? '',
        ]);
    }

    public static function forPhone(int $phoneId): array {
        return DB::fetchAll(
            "SELECT s.* FROM services s 
             JOIN phone_services ps ON ps.service_id = s.id 
             WHERE ps.phone_id = ?",
            [$phoneId]
        );
    }

    public static function attach(int $phoneId, int $serviceId): void {
        DB::insert('phone_services', [
            'phone_id'   => $phoneId,
            'service_id' => $serviceId,
        ]);

        $service = self::find($serviceId);
        if ($service) {
            Phone::updateBalance(
                $phoneId,
                -(float)$service['price'],
                'service_charge',
                'Услуга: ' . $service['name']
            );
        }
    }

    public static function detach(int $phoneId, int $serviceId): void {
        DB::query("DELETE FROM phone_services WHERE phone_id = ? AND service_id = ?",
            [$phoneId, $serviceId]);
    }
}