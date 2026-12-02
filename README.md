# Training Institute Management System

A Laravel application for managing students and courses. The Workshop 1 version treats students and courses as independent resources.

## Requirements

- PHP 8.3 or later
- Composer
- MySQL

## Setup

1. Install PHP dependencies:

   ```sh
   composer install
   ```

2. Create the local environment file and generate an application key:

   ```sh
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows PowerShell, use `Copy-Item .env.example .env`.

3. Create a MySQL database named `WorkshopDB` and update the database credentials in `.env`.

4. Run the migrations and start Laravel:

   ```sh
   php artisan migrate
   php artisan serve
   ```

Open `http://127.0.0.1:8000` to manage students and courses.

## Features

- Create, list, view, edit, and delete students and courses
- Server-side validation with form error feedback
- Paginated resource lists
- CSRF-protected forms and method spoofing for updates and deletes

## Tests

Run the feature and unit test suites with:

```sh
php artisan test
```
