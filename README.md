# Nurse Skill Academy API

RESTful API backend for Nurse Skill Academy, an e-learning platform for nursing students. Built with Laravel and secured with Laravel Sanctum token authentication.

## Features

- User authentication: register, login, logout, and change password
- Token-based API protection with Laravel Sanctum
- Courses: browse publicly, create, update, and delete when authenticated
- Categories: organize courses by nursing specialty
- Questions: quiz question bank with full CRUD
- Quiz attempts: submit and review student attempts
- Enrollments: enroll in courses and track enrollment status

## Tech Stack

- PHP
- Laravel
- Laravel Sanctum
- MySQL

## API Endpoints

Public:
- POST /api/register
- POST /api/login
- GET /api/categories
- GET /api/questions
- GET /api/courses
- GET /api/courses/{course}

Protected (Sanctum token required):
- GET /api/me
- POST /api/logout
- POST /api/change-password
- POST, PUT, DELETE /api/categories
- POST, PUT, DELETE /api/questions
- POST, PUT, DELETE /api/courses
- GET, POST /api/attempts
- GET, POST, PUT /api/enrollments

## Getting Started

1. Clone the repository
2. Run: composer install
3. Copy .env.example to .env and set your database credentials
4. Run: php artisan key:generate
5. Run: php artisan migrate
6. Run: php artisan serve

## Frontend

The frontend for this API is available here:
https://github.com/duaa-amer123/nurse-skill-academy
