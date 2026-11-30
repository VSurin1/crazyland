# Crazy Land

Laravel API и Vue 3 с Vite работают через Docker Compose. Структура доменов описана в [AGENTS.md](AGENTS.md).

## Показ Codex

Открой проект из корня. Для команд приложения нужен запущенный Docker Compose из `server/`.

1. **Скилл.** Введи `$check-backend Проверь регистрацию маршрута /api/user и покажи, как он защищён`. Codex прочитает [инструкции проверки](.agents/skills/check-backend/SKILL.md) и выберет команды под задачу.
2. **Субагент.** Попроси Codex запустить [`backend_reviewer`](.codex/agents/backend_reviewer.toml) и поручить ему ревью маршрута `/api/user`.
3. **Команды.** Из корня проекта запусти `make api-routes` для просмотра маршрутов, `make backend-lint` для проверки Pint или `make test` для PHPUnit с SQLite в памяти. В [Makefile](Makefile) также есть `make build` для сборки Vue и `make migrate` для миграций. В интерактивном Codex CLI введи `/mcp`, чтобы открыть список MCP-серверов.
4. **MCP.** Context7 подключается через [.codex/config.toml](.codex/config.toml). Для первого входа запусти `codex mcp login context7` из корня и подтверди вход в браузере. В новом чате дай запрос «Через Context7 найди документацию Laravel 13 о Form Request и покажи, где задаётся авторизация запроса. Ответь текстом и приведи ссылку на документацию».

## Админка главной страницы

Панель Filament находится по адресу `/admin`. Она управляет баннерами и тарифными изображениями, условиями акций, текстами разделов, видами развлечений, аттракционами, возрастными группами, локациями, телефонами и ссылками. Сохранённые правки сразу доступны на главной.

После `make migrate` создай учётную запись и выдай ей доступ. Команды для существующей учётной записи начинаются с `admin:access` с её email.

```sh
cd server
docker compose exec app php artisan make:filament-user --panel=admin
docker compose exec app php artisan admin:access admin@example.com
```

Чтобы отозвать доступ, добавь к `admin:access` флаг `--revoke`.

## Очередь писем

Laravel ставит письма регистрации и восстановления пароля в очередь `mail` в Redis. Docker Compose запускает отдельный сервис `mail-worker`, который отправляет их через SMTP и делает до трёх попыток на задание. Для локальной отладки можно задать `QUEUE_MAIL_MAILER=log` в `server/.env`.

```sh
cd server
docker compose up -d --build
docker compose logs -f mail-worker
```

После изменения PHP-кода попроси воркер перезапуститься по завершении текущего задания. Неудачные задания можно посмотреть через `queue:failed`.

```sh
docker compose exec app php artisan queue:restart
docker compose exec app php artisan queue:failed
```
