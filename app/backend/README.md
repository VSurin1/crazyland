# Crazy Land · Laravel API

Бэкенд Crazy Land работает на Laravel 13 и PHP 8.5 в Docker Compose. Nginx передаёт запросы `/api/…` в Laravel. В локальном окружении MySQL хранит данные, а Redis обслуживает кэш и сессии. [Конфигурация Docker Compose](../../server/docker-compose.yaml)

## Локальный запуск

Из корня проекта создайте файлы окружения, если их ещё нет:

```bash
test -f server/.env || cp server/.env.example server/.env
test -f app/backend/.env || cp app/backend/.env.example app/backend/.env
```

Проверьте `APP_URL`, порты и настройки MySQL в `server/.env`. Для запуска Nginx подготовьте сертификат `server/nginx/certs/localhost.crt` и ключ `server/nginx/certs/localhost.key`. Если используете `crazyland-loc.pp.ua`, настройте разрешение этого имени на `127.0.0.1`. [Конфигурация Nginx](../../server/nginx/default.conf)

Из каталога `server/` запустите контейнеры и установите зависимости PHP:

```bash
docker compose up -d --build
docker compose exec -T app composer install
```

Если в `app/backend/.env` нет значения `APP_KEY`, один раз выполните из `server/` команду `docker compose exec -T app php artisan key:generate`. Затем из корня проекта запустите `make storage-link` и `make migrate`.

Начальные изображения главной входят в репозиторий в `storage/app/public/home/`. MySQL хранит пути относительно диска Laravel `public`, а `GET /api/home` возвращает готовые URL. Миграция обновляет пути существующих записей. Новые загрузки в хранилище игнорируются Git.

Начальный контент главной загружает `HomePageSeeder`. `make migrate` запускает его после миграций. Повторный запуск сохраняет правки в уже заполненной базе.

## Команды

Запускайте цели из корня проекта. [Makefile](../../Makefile)

| Команда | Назначение |
| --- | --- |
| `make migrate` | Применить миграции к локальной базе MySQL и запустить сидер главной. |
| `make seed-home` | Заполнить главную начальными данными. |
| `make storage-link` | Открыть доступ к диску `public` по URL `/storage/…`. |
| `make api-routes` | Показать зарегистрированные API-маршруты. |
| `make backend-lint` | Проверить форматирование PHP через Pint. |
| `make test` | Запустить PHPUnit с SQLite в памяти. |
| `make test TEST_ARGS='--filter=ExampleTest'` | Запустить тесты по фильтру. |
| `make laravel-clear` | Очистить кэши Laravel через `optimize:clear`. |

Остальные команды Artisan запускайте из `server/` через `docker compose exec -T app php artisan`.

## Структура бэкенда

- Маршруты API регистрируются в `routes/api.php`. `GET /api/user` возвращает текущего пользователя и защищён через `auth:sanctum`. Маршрут `GET /up` проверяет, что Laravel запускается. [Маршруты API](routes/api.php) · [Подключение маршрутов](bootstrap/app.php)
- В `app/Domains/<Domain>/` размещайте события, исключения, слушатели, модели и сервисы. Сервис выполняет предметные операции и объединяет связанные записи в транзакцию.
- Контроллеры, Form Requests и API Resources группируйте по домену в соответствующих каталогах `app/Http/`. Используйте Form Request, когда нужна валидация входных данных или отдельная проверка доступа. Контроллер передаёт сервису проверенные входные данные, если они есть, и формирует ответ с помощью ресурса.
- Миграции, фабрики и сидеры размещайте в `database/`, тесты — в `tests/Feature/` и `tests/Unit/`. Для пользователей используйте существующую модель `App\Models\User`. [Соглашения проекта](../../AGENTS.md)

[Документация Laravel 13](https://laravel.com/docs/13.x) · [Документация Sanctum](https://laravel.com/docs/13.x/sanctum)
