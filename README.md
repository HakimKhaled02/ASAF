# Laravel Project

A Laravel application setup with MySQL, HTML, CSS, and JavaScript.

## Requirements

- PHP >= 8.1
- Composer
- Node.js & NPM
- MySQL (via XAMPP)
- XAMPP

## Installation

1. Install dependencies:
```bash
composer install
npm install
```

2. Copy environment file:
```bash
copy .env.example .env
```

3. Generate application key:
```bash
php artisan key:generate
```

4. Configure database in `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=
```

5. Run migrations:
```bash
php artisan migrate
```

6. Start development server:
```bash
php artisan serve
```

## XAMPP Setup

1. Start Apache and MySQL from XAMPP Control Panel
2. Create your database in phpMyAdmin (http://localhost/phpmyadmin)
3. Update `.env` with your database credentials
4. Access your application at http://localhost:8000

