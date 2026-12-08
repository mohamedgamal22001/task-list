# Task List

A Laravel 10 web application for managing a paginated list of tasks.

## Features

- View tasks in a paginated list
- Create, edit, show, and delete tasks
- Toggle a task's completed state
- Validate task title and description fields

## Tech stack

- Laravel 10
- PHP 8.1+
- MySQL or another Laravel-supported database
- Laravel Vite tooling

## Setup

```bash
git clone https://github.com/mohamedgamal22001/task-list.git
cd task-list
composer install
cp .env.example .env
php artisan key:generate
```

Set the database connection in `.env`, then run:

```bash
php artisan migrate
npm install
npm run build
php artisan serve
```
