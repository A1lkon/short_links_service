# Short Links

Сервис коротких ссылок на Laravel с личным кабинетом
и сохранением статистики переходов.

## Возможности

- регистрация и авторизация;
- создание коротких ссылок;
- редирект на оригинальный URL;
- сохранение IP-адреса и времени перехода;
- просмотр общего количества переходов;
- просмотр истории переходов;
- удаление собственных ссылок;
- личный кабинет на Filament v3;
- просмотр MySQL через Adminer.

## Стек

- PHP 8.3
- Laravel 13
- Filament 3
- MySQL 8.4
- Laravel Sail
- Docker Compose
- Adminer

## Установка

```bash
git clone https://github.com/USERNAME/test-assignment.git
cd test-assignment
cp .env.example .env
composer install
docker compose up -d --build
docker compose exec laravel.test php artisan key:generate
docker compose exec laravel.test php artisan migrate