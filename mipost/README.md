<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## Base ISC305

Este proyecto usa Laravel 13 y PHP 8.5. El inicio incluye autenticación web por sesión, API con tokens personales Sanctum, limitación de intentos y `ModelBase` con SoftDeletes y auditoría para futuras entidades. `User` conserva su autenticación propia y no se crean usuarios predeterminados.

La migración de tokens ya se aplicó a la base local; en otras instalaciones, ejecuta `php artisan migrate` para agregar esa tabla. No uses `migrate:fresh`. La sesión web usa el controlador `file` configurado en `.env`.

El login web está en `/login`; al autenticar abre `/dashboard`. La API ofrece `POST /api/login`, `GET /api/me` y `POST /api/logout`. El token API expira en dos horas y Logout revoca únicamente el token actual. Importa `postman/ISC305-Auth.postman_collection.json`, configura `email` y `password` en un entorno local y ejecuta Login para guardar el token de prueba.

## CRUD de Departamento y Persona

Las migraciones originales de `departamentos` y `personas` ya contienen auditoría y `softDeletes()`. En esta base local aún figuran pendientes; aplica `php artisan migrate` antes de usar los módulos para crear ambas tablas. Persona tiene DNI único, fecha de nacimiento y una FK obligatoria hacia Departamento. Un departamento no se puede mover a la papelera mientras tenga personas activas.

Los modelos `Departamento` y `Persona` heredan de `ModelBase`; la relación es `Departamento hasMany Persona` y `Persona belongsTo Departamento`. Los campos `created_by`, `updated_by` y `deleted_by` se asignan en los eventos del modelo y no se aceptan desde formularios ni JSON. Todos los usuarios autenticados comparten acceso porque el proyecto no define roles.

El SSR protegido está en `/departamentos` y `/personas`; tiene búsqueda inmediata, paginación de servidor, filtros, formularios y papelera con restauración. La API protegida por Sanctum ofrece los CRUD paginados bajo `/api/departamentos` y `/api/personas`, con sus rutas `/papelera` y `/{id}/restaurar`. La búsqueda de departamentos usa nombre; la de personas usa DNI/nombre y admite `departamento_id`.

La colección `postman/ISC305-Auth.postman_collection.json` incluye login, llamadas de autenticación y CRUD API. Las factories y seeders `DepartamentoFactory`, `PersonaFactory`, `DepartamentoSeeder` y `PersonaSeeder` están creados, pero no se ejecutaron. Requieren el usuario `admin@mipost.test`; `PersonaSeeder` crea primero los cinco departamentos y después veinte personas, atribuyendo ambos a ese usuario. Para ejecutarlos más adelante, usa `php artisan db:seed --class=Database\Seeders\DepartamentoSeeder` y `php artisan db:seed --class=Database\Seeders\PersonaSeeder`.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
