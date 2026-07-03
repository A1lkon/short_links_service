<?php

use App\Http\Controllers\RedirectShortLinkController;
use Illuminate\Support\Facades\Route;

/**
 * Отдельной главной страницы нет.
 * Сразу отправляем пользователя в личный кабинет.
 */
Route::redirect('/', '/admin');

/**
 * Обрабатывает ссылки вида:
 * http://localhost:8000/a1b2c3
 *
 * Ограничение не позволяет этому маршруту перехватывать
 * /admin, /login и другие системные адреса.
 */
Route::get('/{code}', RedirectShortLinkController::class)
    ->where('code', '[a-zA-Z0-9]{6}')
    ->name('short-links.redirect');