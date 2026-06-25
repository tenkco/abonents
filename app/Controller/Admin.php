<?php
namespace Controller;
use Src\{View, Request, Route};
use Model\{Client, Phone, Service};

class Admin {
    public function dashboard(): string {
        \Middleware\AuthMiddleware::role('admin');
        return (string) new View('admin.dashboard', [
            'clients_count'  => count(Client::all()),
            'phones_count'   => count(Phone::all()),
            'services_count' => count(Service::all()),
        ]);
    }

    public function clients(Request $req): string {
        \Middleware\AuthMiddleware::role('admin');
        if ($req->method === 'POST' && !empty($req->fio)) {
            Client::create([
                'fio'           => $req->fio,
                'passport'      => $req->passport,
                'address'       => $req->address,
                'contact_phone' => $req->contact_phone,
            ]);
            (new Route())->redirect('admin/clients');
        }
        return (string) new View('admin.clients', ['clients' => Client::all()]);
    }

    public function phones(Request $req): string {
        \Middleware\AuthMiddleware::check();
        \Middleware\AuthMiddleware::role('admin');

        if ($req->method === 'POST') {
            if ($req->action === 'add') {
                $clientId = (int)($req->client_id ?? 0);
                $number = trim($req->number ?? '');

                if (empty($clientId) || empty($number)) {
                    return (string) new View('admin.phones', [
                        'phones'   => Phone::all(),
                        'clients'  => Client::all(),
                        'services' => Service::all(),
                        'error'    => 'Выберите клиента и заполните номер телефона',
                    ]);
                }

                $client = Client::find($clientId);
                if (!$client) {
                    return (string) new View('admin.phones', [
                        'phones'   => Phone::all(),
                        'clients'  => Client::all(),
                        'services' => Service::all(),
                        'error'    => 'Выбранный клиент не найден',
                    ]);
                }

                try {
                    Phone::create([
                        'number'    => $number,
                        'client_id' => $clientId,
                        'balance'   => (float)($req->balance ?? 0),
                        'status'    => $req->status ?? 'active',
                    ]);
                } catch (\Exception $e) {
                    return (string) new View('admin.phones', [
                        'phones'   => Phone::all(),
                        'clients'  => Client::all(),
                        'services' => Service::all(),
                        'error'    => 'Ошибка: ' . $e->getMessage(),
                    ]);
                }

                (new Route())->redirect('admin/phones');
            }
            elseif ($req->action === 'topup') {
                Phone::updateBalance(
                    (int)$req->phone_id,
                    (float)$req->amount,
                    'deposit',
                    'Пополнение оператором'
                );
                (new Route())->redirect('admin/phones');
            }
            elseif ($req->action === 'attach') {
                Service::attach((int)$req->phone_id, (int)$req->service_id);
                (new Route())->redirect('admin/phones');
            }
        }

        return (string) new View('admin.phones', [
            'phones'   => Phone::all(),
            'clients'  => Client::all(),
            'services' => Service::all(),
        ]);
    }

    public function services(Request $req): string {
        \Middleware\AuthMiddleware::check();
        \Middleware\AuthMiddleware::role('admin');

        if ($req->method === 'POST') {

            if ($req->action === 'add') {
                $name = trim($req->name ?? '');
                $price = (float)($req->price ?? 0);
                $description = trim($req->description ?? '');

                if (empty($name)) {
                    return (string) new View('admin.services', [
                        'services' => Service::all(),
                        'error'    => 'Введите название услуги',
                    ]);
                }

                if ($price <= 0) {
                    return (string) new View('admin.services', [
                        'services' => Service::all(),
                        'error'    => 'Укажите корректную стоимость',
                    ]);
                }

                try {
                    Service::create([
                        'name'        => $name,
                        'price'       => $price,
                        'description' => $description,
                    ]);
                } catch (\Exception $e) {
                    return (string) new View('admin.services', [
                        'services' => Service::all(),
                        'error'    => 'Ошибка: ' . $e->getMessage(),
                    ]);
                }

                (new Route())->redirect('admin/services');
            }
            elseif ($req->action === 'delete' && !empty($req->id)) {
                DB::query("DELETE FROM services WHERE id = ?", [(int)$req->id]);
                (new Route())->redirect('admin/services');
            }
        }

        return (string) new View('admin.services', [
            'services' => Service::all(),
        ]);
    }
}