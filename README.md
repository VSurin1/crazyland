# Crazy Land

Laravel API и Vue 3 с Vite работают через Docker Compose. Структура доменов описана в [AGENTS.md](AGENTS.md).

## Показ Codex

Открой проект из корня. Для команд приложения нужен запущенный Docker Compose из `server/`.

1. **Скилл.** Введи `$check-backend Проверь регистрацию маршрута /api/user и покажи, как он защищён`. Codex прочитает [инструкции проверки](.agents/skills/check-backend/SKILL.md) и выберет команды под задачу.
2. **Субагент.** Попроси Codex запустить [`backend_reviewer`](.codex/agents/backend_reviewer.toml) и поручить ему ревью маршрута `/api/user`.
3. **Команды.** Из корня проекта запусти `make api-routes` для просмотра маршрутов, `make backend-lint` для проверки Pint или `make test` для PHPUnit с SQLite в памяти. В [Makefile](Makefile) также есть `make build` для сборки Vue и `make migrate` для миграций. В интерактивном Codex CLI введи `/mcp`, чтобы открыть список MCP-серверов.
4. **MCP.** Context7 подключается через [.codex/config.toml](.codex/config.toml). Для первого входа запусти `codex mcp login context7` из корня и подтверди вход в браузере. В новом чате дай запрос «Через Context7 найди документацию Laravel 13 о Form Request и покажи, где задаётся авторизация запроса. Ответь текстом и приведи ссылку на документацию».
