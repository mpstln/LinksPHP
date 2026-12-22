# Quick Links

Сервис сокращения ссылок с кэшированием редиректов, генерацией QR-кодов на лету, алгоритмом кодирования Base62 и асинхронным сбором аналитики переходов.

**Демо:** [https://ql.com](https://quick-links-944u.onrender.com/) *(на бесплатном тарифе Render первый запуск после простоя может занять 30–50 секунд)*.

## Стек технологий

* **Backend:** PHP 8.3+, Laravel 13, Laravel Breeze
* **База данных и кэш:** MySQL (TiDB Cloud), Redis (`predis/predis`)
* **Почта:** Кастомный HTTP-транспорт через Google Apps Script API
* **Frontend:** Blade, Tailwind CSS, Alpine.js, Chart.js, Vite
* **Пакеты:** `simplesoftwareio/simple-qrcode`
* **Инфраструктура и CI/CD:** Docker (Nginx + PHP-FPM + Redis + Supervisor), GitHub Actions, GHCR, Render

## Возможности

* Авторизация, регистрация, сброс пароля и подтверждение email
* Генерация уникальных коротких кодов без коллизий через Base62
* Кэширование редиректов и SVG QR-кодов в оперативной памяти Redis
* Асинхронная запись статистики переходов через фоновые очереди (Queues)
* Детальная аналитика: переходы по дням, источникам (Referer), браузерам и ОС
* Интерактивные графики активности за 30 дней, 6 месяцев и 5 лет
* Автоматическая сборка Docker-образа и деплой при пуше в `main` через GitHub Actions

## Схема базы данных

![Схема базы данных](https://i.postimg.cc/13xFS9Mn/image.png)

## Скриншоты интерфейса

### Главная страница

![Главная страница](https://i.postimg.cc/13xFS9Mt/image-copy.png)

### Мои ссылки

![Мои ссылки](https://i.postimg.cc/QdL7DXSd/image-copy-2.png)

### Детальная статистика и графики

![Статистика](https://i.postimg.cc/XYM5WVxv/image-copy-3.png)

## Установка и запуск

### Вариант 1: Через Docker

1. Клонируйте репозиторий и создайте файл `.env`:

   ```bash
   git clone https://github.com/mpstln/LinksPHP
   cd LinksPHP
   cp .env.example .env
   ```

2. Заполните параметры подключения к MySQL и почте в `.env`, затем запустите контейнер (внутри автоматически поднимутся Nginx, PHP-FPM, Redis и воркер очередей):

   ```bash
   docker compose up -d --build
   ```

Приложение будет доступно по адресу `http://localhost:8080`.

### Вариант 2: Локально (PHP + Composer + Node.js)

1. Установите зависимости и сгенерируйте ключ приложения:

   ```bash
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   ```

2. Настройте подключение к MySQL, Redis и почте в `.env`, выполните миграции и соберите фронтенд:

   ```bash
   php artisan migrate
   npm run build
   ```

3. Запустите сервер Redis, веб-сервер и обработчик очередей в отдельных терминалах:

   ```bash
   redis-server
   php artisan serve
   php artisan queue:work
   ```

Приложение будет доступно по адресу `http://127.0.0.1:8000`.
