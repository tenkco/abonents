<?php
namespace Controller;

use Src\{View, Request, Session, Route};
use Model\User;
use Model\Client as ClientModel;

class Site {
    public function index(Request $req): string {
        return (string) new View('site.index');
    }

    public function login(Request $req): string {
        $error = '';
        if ($req->method === 'POST') {
            $user = User::findByLogin($req->login ?? '');
            if ($user && User::checkPassword($req->password ?? '', $user['password'])) {
                Session::set('user_id', $user['id']);
                Session::set('role',    $user['role']);
                $redirect = $user['role'] === 'admin' ? 'admin' : 'client';
                (new Route())->redirect($redirect);
            }
            $error = 'Неверный логин или пароль';
        }
        return (string) new View('site.login', ['error' => $error]);
    }

    public function signup(Request $req): string {
        $error = '';

        if ($req->method === 'POST') {
            $fio      = trim($req->fio ?? '');
            $passport = trim($req->passport ?? '');
            $login    = trim($req->login ?? '');
            $password = $req->password ?? '';
            $passwordConfirm = $req->password_confirm ?? '';

            if (empty($fio) || empty($passport) || empty($login) || empty($password)) {
                $error = 'Заполните все обязательные поля (ФИО, паспорт, логин, пароль)';
            } elseif ($password !== $passwordConfirm) {
                $error = 'Пароли не совпадают';
            } elseif (strlen($password) < 4) {
                $error = 'Пароль должен содержать минимум 4 символа';
            } elseif (User::findByLogin($login)) {
                $error = 'Логин уже занят';
            } else {
                $clientId = ClientModel::create([
                    'fio'           => $fio,
                    'passport'      => $passport,
                    'address'       => trim($req->address ?? ''),
                    'contact_phone' => trim($req->contact_phone ?? ''),
                ]);

                User::create([
                    'login'     => $login,
                    'password'  => $password,
                    'role'      => 'client',
                    'client_id' => $clientId,
                ]);

                (new Route())->redirect('client');
            }
        }

        return (string) new View('site.signup', ['error' => $error]);
    }

    public function logout(): void {
        Session::clear('user_id');
        Session::clear('role');
        (new Route())->redirect('login');
    }
}