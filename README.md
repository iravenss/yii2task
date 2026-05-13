# Каталог книг (Yii2 Advanced + MySQL)

Веб-приложение: каталог книг и авторов, связь книга–автор (многие ко многим), подписка гостя на автора по телефону, отчёт «топ-10 авторов по числу книг за год», опциональные SMS через SMSPilot при появлении новой книги (очередь `yii2-queue`).

Стек: **PHP 8+**, **Yii 2 Advanced**, **MySQL 8**, **Bootstrap 5**, **Docker** (опционально).

## Требования

- PHP **8.0+** с расширениями: `intl`, `pdo_mysql`, `mbstring`, `json`, `openssl`, `gd` или аналог (для обложек в Docker включён `gd`).
- Composer 2.
- MySQL 8.x (или MariaDB актуальной ветки).

## Установка (локально)

1. Клонировать репозиторий (без каталога `vendor` — он ставится через Composer).

2. Сгенерировать локальные конфиги из шаблона **Development** (файлы `*-local.php` не хранятся в git):

   ```bash
   php init --env=Development --overwrite=All
   ```

3. Скопировать окружение и при необходимости поправить доступ к БД:

   ```bash
   cp .env.example .env
   ```

   Для MySQL на хосте с портом из `.env` (`DB_HOST`, `DB_PORT`, `DB_USER`, `DB_PASSWORD`, `DB_NAME`) значения должны совпадать с реальным инстансом.

4. Установить зависимости:

   ```bash
   composer install
   ```

5. Применить миграции:

   ```bash
   php yii migrate/up --interactive=0
   ```

   Если переменные БД не подхватываются из shell, задайте их явно (пример для типичного `.env`):

   ```bash
   DB_HOST=127.0.0.1 DB_PORT=33060 DB_USER=yii2 DB_PASSWORD=yii2 DB_NAME=yii2advanced php yii migrate/up --interactive=0
   ```

6. Веб-корень фронтенда: `frontend/web`. Пример встроенного сервера PHP:

   ```bash
   php -S 127.0.0.1:8080 -t frontend/web
   ```

   Откройте в браузере `http://127.0.0.1:8080`. После миграций доступны пользователи: **`admin` / `admin12345`**, **`demo` / `demo12345`** (см. миграцию `m260513_120100_seed_admin_demo_users`).

## Установка (Docker)

```bash
cp .env.example .env
php init --env=Development --overwrite=All
docker compose build
docker compose up -d
docker compose exec php composer install
docker compose exec php php yii migrate/up --interactive=0
```

Сайт: `http://localhost:8080` (порт из `HTTP_PORT` в `.env`).

## Очередь SMS и логи

После создания книги задача попадает в таблицу `queue`. Чтобы обработать её:

```bash
# с хоста, если БД на 127.0.0.1:33060:
DB_HOST=127.0.0.1 DB_PORT=33060 DB_USER=yii2 DB_PASSWORD=yii2 DB_NAME=yii2advanced php yii queue/run -v
```

В Docker:

```bash
docker compose exec php php yii queue/run -v
```

Статистика очереди: `php yii queue/info`.

Логи воркера (консольное приложение):

- `console/runtime/logs/notify-subscribers.log` — этапы джобы;
- `console/runtime/logs/smspilot.log` — ответы API SMSPilot.

При запросах из браузера SMS могут дополнительно писаться в `frontend/runtime/logs/smspilot.log`.

Тестовый ключ API по умолчанию задан в коде (`SmsPilotClient::DEFAULT_TEST_API_KEY`); переопределение: переменная окружения `SMSPILOT_API_KEY`.

## Как проверить функциональность

| Что проверить | Как |
|---------------|-----|
| Каталог книг/авторов для гостя | Без входа открыть «Книги», «Авторы», карточку книги/автора. |
| Подписка гостя | На странице автора ввести телефон, отправить форму подписки. |
| CRUD (книги, авторы) | Войти под пользователем с миграции, создать/изменить/удалить сущности. |
| Отчёт топ-10 за год | Страница «Отчёт», выбор года, список авторов. |
| SMS (опционально) | Создать книгу с автором, у которого есть подписчики; выполнить `queue/run`; посмотреть логи выше. |

Автотесты (нужна БД; переменные из `.env` подхватываются через `tests/load-env.php`):

```bash
composer tests
```

## Структура репозитория

- `frontend/` — основной публичный каталог (книги, авторы, отчёт, подписки).
- `backend/` — дополнительная админ-зона (только для авторизованных).
- `common/` — модели, сервисы, репозитории, джобы.
- `console/` — миграции, консоль, команда `yii queue/*`.

В архив для проверки **не включайте** `vendor/`, `*/runtime/*` (кроме `.gitkeep`), загруженные обложки, локальный `.env` — для этого настроен `.gitignore`.

## Публикация в Git

Пример первого push в удалённый репозиторий:

```bash
git remote add origin https://github.com/iravenss/yii2task.git
git push -u origin main
```

## Лицензия

Шаблон Yii2 Advanced — BSD-3-Clause (см. `composer.json`).
