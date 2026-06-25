<?php
use Src\Route;

Route::add('',                 [Controller\Site::class,   'index']);
Route::add('login',            [Controller\Site::class,   'login']);
Route::add('logout',           [Controller\Site::class,   'logout']);
Route::add('signup',           [Controller\Site::class,   'signup']);
Route::add('client',           [Controller\Client::class, 'dashboard']);
Route::add('admin',            [Controller\Admin::class,  'dashboard']);
Route::add('admin/clients',    [Controller\Admin::class,  'clients']);
Route::add('admin/phones',     [Controller\Admin::class,  'phones']);
Route::add('admin/services',   [Controller\Admin::class,  'services']);