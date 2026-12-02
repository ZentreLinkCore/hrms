# HRMS — Human Resource Management System

A full-stack HR management application built with Laravel and Vue.js, designed to centralize HR operations through employee, manager, HR, timekeeping, payroll and administration portals.

## Features

- Employee and manager self-service portals
- HR, timekeeping, payroll and administration modules
- Attendance recording and history
- Account authentication and biometric device registration flows
- Transaction logs
- Real-time broadcasting with Pusher or Laravel Reverb
- AI chatbot and experimental Laravel AI SDK / MCP agent integration

## Technology stack

| Layer | Technologies |
| --- | --- |
| Backend | PHP, Laravel 13, Laravel Sanctum |
| Frontend | Vue 3, Vue Router, Pinia, PrimeVue, Bootstrap, Tailwind CSS |
| Database | MySQL |
| Build tools | Composer, npm, Vite |
| Real-time | Laravel Echo, Pusher, Laravel Reverb |
| AI integration | Laravel AI SDK, Laravel MCP, Gemini configuration |
| Development checks | PHPUnit, Laravel Pint |

## Architecture

```mermaid
flowchart TD
    A[Vue 3 web client] --> B[Laravel API]
    B --> C[Sanctum authentication]
    B --> D[Portal controllers]
    D --> E[(MySQL)]
    B --> F[Broadcasting]
    B --> G[AI and MCP integration]
```

API routes are organized by portal under `routes/api/`, with authenticated routes grouped through Sanctum in `routes/api.php`.

## Local development

Use PHP compatible with the locked Composer dependencies, Composer, Node.js compatible with Vite 7, npm and MySQL.

```bash
git clone https://github.com/ZentreLinkCore/hrms.git
cd hrms
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configure your local database and application URLs in `.env`. Configure broadcasting and AI credentials if needed. Never commit secrets. Create a local development database before running migrations.

```bash
php artisan migrate
php artisan serve
```

In a separate terminal:

```bash
npm run dev
```

For a production frontend build, run `npm run build`. For background jobs, run `php artisan queue:work` when required. If using Reverb, configure its environment variables and run `php artisan reverb:start`.

## Development checks

```bash
php artisan route:list --path=api
php artisan test
vendor/bin/pint --test
```

Use a dedicated test database. Setup and checks may require additional local configuration; these commands have not been validated in a fresh installation for this documentation update.

## Portfolio

Part of the [ZentreLinkCore](https://github.com/ZentreLinkCore) personal development workspace.
