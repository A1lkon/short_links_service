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

Adminer доступен локально по адресу:

http://localhost:8081

Данные для входа:
- Server: mysql
- Username: sail
- Password: password
- Database: test_assignment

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
git clone https://github.com/A1lkon/short_links_service
cd short_links_service
cp .env.example .env
composer install
docker compose up -d --build
docker compose exec laravel.test php artisan key:generate
docker compose exec laravel.test php artisan migrate