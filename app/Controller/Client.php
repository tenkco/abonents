<?php
namespace Controller;

use Src\{View, Session, Request};
use Model\Client as ClientModel;
use Model\{Phone, Service, Transaction, User};

class Client {
    public function dashboard(Request $req): string {
        \Middleware\AuthMiddleware::check();
        \Middleware\AuthMiddleware::role('client');

        $user = User::findById((int) Session::get('user_id'));

        if (!$user || empty($user['client_id'])) {
            return (string) new View('client.dashboard', [
                'client' => ['fio' => 'Неизвестно', 'passport' => '-', 'address' => '-', 'contact_phone' => '-'],
                'data'   => []
            ]);
        }

        $client = ClientModel::find((int) $user['client_id']);

        if (!$client) {
            return (string) new View('client.dashboard', [
                'client' => ['fio' => 'Неизвестно', 'passport' => '-', 'address' => '-', 'contact_phone' => '-'],
                'data'   => []
            ]);
        }

        $phones = Phone::byClient($client['id']);

        $data = [];
        foreach ($phones as $phone) {
            $history = Transaction::forPhone($phone['id']);

            $balanceAfterOperations = [];
            $runningBalance = 0.0;
            $sortedHistory = array_reverse($history);
            foreach ($sortedHistory as $t) {
                $runningBalance += (float)$t['amount'];
                $balanceAfterOperations[$t['id']] = $runningBalance;
            }

            $data[] = [
                'phone'              => $phone,
                'services'           => Service::forPhone($phone['id']),
                'history'            => $history,
                'balanceAfter'       => $balanceAfterOperations,
            ];
        }

        return (string) new View('client.dashboard', [
            'client' => $client,
            'data'   => $data,
        ]);
    }
}