# mysite — эталонный проект курса

Небольшой сайт, показывающий страницы из MariaDB. Используется как эталонный проект курса «Виртуализация и контейнеризация».

## Стек

- nginx;
- PHP-FPM 8.4;
- MariaDB 11.4;
- Docker Compose V2;
- GitHub Actions и GHCR.

Версии базовых образов зафиксированы в `versions.env`.

## Быстрый запуск

```bash
cp .env.example .env
bash scripts/init-secrets.sh
docker compose up -d --build
```

Сайт: `http://localhost:8080`.

Проверка:

```bash
./tests/smoke.sh
docker compose exec -T backend php /var/www/tests/tests.php
```

Полная проверка чистого production-развёртывания:

```bash
MYSITE_NGINX_IMAGE=mysite-nginx:dev \
MYSITE_BACKEND_IMAGE=mysite-backend:dev \
MYSITE_HTTP_PORT=8085 BASE_URL=http://localhost:8085 \
bash tests/prod-check.sh
```

Скрипт проверяет запуск без bind mounts исходного кода, файловые секреты, работу от непривилегированного пользователя, HTTP 400/404/503 и сохранность данных после перезапуска.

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

`compose.prod.yaml` использует опубликованные образы `mysite-nginx` и `mysite-backend` из GHCR, SQL-скрипты инициализации и файловые секреты. Для локальной проверки до публикации образов используйте `compose.yaml`.

## Структура

```text
site/static/        статические ресурсы nginx
site/app/
├── modules/        Database и Page
├── templates/      шаблон страницы
├── config.php      настройки приложения и БД
└── index.php       точка входа
docker/nginx/       Dockerfile и конфигурация nginx
docker/backend/     Dockerfile backend и php.ini
sql/                схема и начальные данные
tests/              smoke-, production- и PHP-тесты
scripts/            вспомогательные скрипты
secrets/            инструкция и локальные файлы секретов
```

Приложение использует структуру из лабораторной работы №8: классы `Database` и `Page`, шаблон `templates/index.tpl`. `Database` адаптирован для MariaDB и подготовленных SQL-запросов.

## Страницы

- `home` — главная;
- `about` — о курсе;
- `contacts` — контакты.

Выбор страницы: `?page=home`, `?page=about`, `?page=contacts`. Отсутствующая страница возвращает HTTP 404. Ошибка подключения к MariaDB возвращает HTTP 503 без вывода технических деталей.

## Учебные секреты

Файлы `secrets/*.txt` создаются скриптом `scripts/init-secrets.sh` и исключены из Git. Это только учебные пароли.
