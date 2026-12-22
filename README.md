# Quick Links

Сервис сокращения ссылок с кэшированием редиректов, генерацией QR-кодов на лету, алгоритмом кодирования Base62 и асинхронным сбором аналитики переходов.

## Стек технологий

* **Backend:** PHP 8.3+, Laravel 13, Laravel Breeze
* **База данных и кэш:** MySQL, Redis (`predis/predis`)
* **Frontend:** Blade, Tailwind CSS, Alpine.js, Chart.js, Vite
* **Пакеты:** `simplesoftwareio/simple-qrcode`

## Возможности

* Авторизация, регистрация, сброс пароля и подтверждение email
* Генерация уникальных коротких кодов без коллизий через Base62
* Кэширование редиректов и SVG QR-кодов в оперативной памяти Redis
* Асинхронная запись статистики переходов через фоновые очереди (Queues)
* Детальная аналитика: переходы по дням, источникам (Referer), браузерам и ОС
* Интерактивные графики активности за 30 дней, 6 месяцев и 5 лет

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

1. Клонируйте репозиторий и перейдите в папку проекта:

   ```bash
   git clone https://github.com
   cd quick-links
   ```

2. Установите зависимости PHP и Node.js:

   ```bash
   composer install
   npm install
   ```

3. Скопируйте файл окружения и сгенерируйте ключ приложения:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Настройте подключение к MySQL, Redis и почте в файле `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_DATABASE=links_php
   DB_USERNAME=root
   DB_PASSWORD=

   CACHE_STORE=redis
   QUEUE_CONNECTION=redis
   REDIS_CLIENT=predis
   REDIS_HOST=127.0.0.1
   REDIS_PORT=6379
   ```

5. Выполните миграции и соберите фронтенд-ассеты:

   ```bash
   php artisan migrate
   npm run build
   ```

6. Запустите сервер Redis, локальный веб-сервер и обработчик фоновых очередей (в отдельных терминалах):

   ```bash
   redis-server
   php artisan serve
   php artisan queue:work
   ```

Приложение будет доступно по адресу `http://127.0.0.1:8000`.
