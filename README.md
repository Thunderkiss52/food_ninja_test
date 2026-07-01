# Food Ninja Short Links

Тестовое приложение на `Laravel 11 + Filament 3`, которое позволяет:

- зарегистрироваться и войти в личный кабинет;
- создать короткую ссылку из обычного URL;
- перейти по короткой ссылке с редиректом на исходный адрес;
- собирать статистику переходов: `IP`, дата и время клика;
- просматривать свои ссылки, общее число кликов и детальную историю переходов.

## Архитектура

Решение сделано без жирных контроллеров:

- `app/Services/ShortLinks/*` — прикладная логика создания, обновления, удаления и редиректа;
- `app/Repositories/Contracts/*` — контракты репозиториев;
- `app/Repositories/Eloquent/*` — Eloquent-реализации репозиториев;
- `app/Filament/Resources/ShortLinkResource.php` — кабинет пользователя на Filament;
- `app/Http/Controllers/ShortLinkRedirectController.php` — тонкий public controller для редиректа.

`ShortLink` хранит саму ссылку и агрегаты (`clicks_count`, `last_visited_at`), а `Visit` хранит историю переходов.

## Быстрый старт

Самый простой способ проверки:

```bash
docker compose up --build
```

После старта приложение доступно на:

- кабинет: `http://localhost:8080/cabinet`
- регистрация: `http://localhost:8080/cabinet/register`

В контейнере автоматически выполняются:

- создание `sqlite` базы;
- миграции;
- сид демо-пользователя.

Демо-аккаунт:

- email: `demo@example.com`
- password: `password`

## Как проверять

1. Открыть `http://localhost:8080/cabinet`.
2. Войти демо-пользователем или зарегистрировать нового.
3. Создать ссылку через кнопку `Create short link`.
4. Скопировать `Short URL` из списка.
5. Открыть короткую ссылку в браузере.
6. Вернуться в кабинет и открыть `Details` у нужной записи.
7. В блоке `Clicks` будет история переходов с IP и временем.

## Локальный запуск без Docker

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

## Тесты

```bash
php artisan test
```

Покрыто:

- редирект и запись статистики;
- доступ в кабинет;
- изоляция ссылок между пользователями;
- сервисная логика create/update/delete.
