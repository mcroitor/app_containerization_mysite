# mysite — эталонный проект курса

Небольшой сайт, показывающий страницы из MariaDB. Используется как эталонный проект курса «Виртуализация и контейнеризация».

## Стек

- nginx;
- PHP-FPM 8.4;
- MariaDB 11.4;
- Docker Compose V2;
- GitHub Actions и GHCR — в последующих лабораторных.

Версии базовых образов зафиксированы в `versions.env`.

## Быстрый запуск

```bash
cp .env.example .env
docker compose up -d --build
```

Сайт: `http://localhost:8080`.

Проверка:

```bash
./tests/smoke.sh
```

Остановка:

```bash
docker compose down
```

Удаление данных MariaDB:

```bash
docker compose down -v
```

## Production-конфигурация

```bash
./scripts/init-secrets.sh
docker compose -f compose.prod.yaml up -d
```

`compose.prod.yaml` использует опубликованные образы `mysite-nginx` и `mysite-backend` из GHCR. Для локальной проверки до публикации образов используйте `compose.yaml`.

## Структура

```text
site/static/        статические ресурсы nginx
site/app/           PHP-приложение
docker/nginx/       Dockerfile и конфигурация nginx
docker/backend/     Dockerfile backend и php.ini
sql/                схема и начальные данные
tests/smoke.sh      интеграционные проверки
scripts/            вспомогательные скрипты
secrets/            инструкция и локальные файлы секретов
```

## Страницы

- `home` — главная;
- `about` — о курсе;
- `contacts` — контакты.

Выбор страницы: `?page=home`, `?page=about`, `?page=contacts`. Отсутствующая страница возвращает HTTP 404. Ошибка подключения к MariaDB возвращает HTTP 503 без вывода технических деталей.

## Учебные секреты

Файлы `secrets/*.txt` создаются скриптом `scripts/init-secrets.sh` и исключены из Git. Это только учебные пароли.
