# CodeIgniter 4 Starter Kit

A v0.2.0 development-preview overlay for the official CodeIgniter 4 app starter. It adds a responsive sidebar dashboard, persistent light/dark themes, Turkish and English interface labels, session-protected routes, a read-only administrator user directory, and a JSON liveness endpoint. Authentication is delegated to the official [CodeIgniter Shield](https://shield.codeigniter.com/).

## Setup

Requires PHP 8.3+ (with the extensions required by the selected CI4 release), Composer and a configured database. Run the following from the kit directory:

```bash
composer create-project codeigniter4/appstarter ci4-app
cd ci4-app
composer require codeigniter4/shield
```

Copy `env` to `.env` (Windows: `copy env .env`) and configure `app.baseURL` and database credentials locally. Never commit `.env`. Follow the [Shield installation guide](https://shield.codeigniter.com/latest/getting_started/install/) for setup and CSRF configuration:

```bash
php spark shield:setup
php spark migrate --all
cd ..
php install.php ci4-app
cd ci4-app
php spark routes
php spark serve
```

Confirm the Shield `session` and `group` filter aliases are available. Use the built-in registration/login routes; assign the `admin` group using Shield's user management CLI (`php spark shield:user` for help) after reviewing your configured groups. Never grant admin rights automatically to registered users.

| Route | Access |
| --- | --- |
| `/dashboard` | Authenticated users |
| `/admin` | Authenticated admin group members |
| `/admin/users` | Admin-only paginated user directory |
| `/api/health` | Public liveness check; not a database readiness check |

## Validation

Run `vendor/bin/phpunit` inside the installed app (Windows: `vendor\bin\phpunit`). The included tests check source-level escaping and route declarations; they do not prove authentication works. Manually verify guest redirects, member denial on `/admin`, administrator access, registration, logout and CSRF behavior before deployment. The GitHub Actions workflow lints PHP 8.3/8.4 source and smoke-tests the installer against a fixture. It does not start a real CI4 application.

## Roadmap

- End-to-end authentication and authorization tests
- User creation, editing, deletion and role administration UI
- Audit logging, full localization (including Shield forms), API token authentication, password recovery configuration
- Docker development environment and reproducible dependency lockfile

## Status

Early development preview. Dependencies are installed separately, not bundled. No production readiness or security audit is claimed.

## Updating an existing installation

Back up the application, then review and merge overlay changes manually. The installer intentionally refuses to overwrite existing files. The theme is stored in browser local storage, while the interface language is stored in the session. This preview uses dependency-free CSS rather than Bootstrap; no commercial template is required.
