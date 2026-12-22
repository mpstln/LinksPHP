# Quick Links

Сервис сокращения ссылок с генерацией QR-кодов на лету, алгоритмом кодирования Base62 и детальной аналитикой переходов.

## Стек технологий

* **Backend:** PHP 8.3+, Laravel 13, Laravel Breeze
* **База данных:** MySQL
* **Frontend:** Blade, Tailwind CSS, Alpine.js, Chart.js, Vite
* **Пакеты:** `simplesoftwareio/simple-qrcode`

## Возможности

* Авторизация, регистрация, сброс пароля и подтверждение email
* Генерация уникальных коротких кодов без коллизий через Base62
* Мгновенная генерация и скачивание QR-кодов в формате SVG
* Аналитика переходов: статистика по дням, источникам (Referer), браузерам и ОС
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

4. Настройте подключение к базе данных и почте в файле `.env`, затем выполните миграции:

   ```bash
   php artisan migrate
   ```

5. Соберите фронтенд-ассеты и запустите локальный сервер:

   ```bash
   npm run build
   php artisan serve
   ```

Приложение будет доступно по адресу `http://127.0.0.1:8000`.
