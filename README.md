# Document Manager (Laravel)

A Laravel application for managing uploaded documents through:
- a web interface (`/documents`)
- a REST API (`/api/documents`)

## Features
- User authentication for web flow (register, login, logout)
- Upload, list, update, delete, and download documents
- Document metadata stored in the database:
  - `title`
  - `description`
  - `mime_type`
  - `file_size`
  - `file_path`
  - `user_id`
- Files stored in `storage/app/public/documents` (local `public` disk)
- Web document access is owner-restricted

## Tech Stack
- PHP + Laravel
- Blade templates (web UI)
- MySQL/SQLite/PostgreSQL supported via Laravel database config
- Vite for frontend assets

## Local Setup
1. Install PHP dependencies:
   ```bash
   composer install
   ```
2. Install JS dependencies:
   ```bash
   npm install
   ```
3. Create environment file and generate app key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Configure your database in `.env`.
5. Run database migrations:
   ```bash
   php artisan migrate
   ```
6. Create the storage symlink:
   ```bash
   php artisan storage:link
   ```
7. Start the app:
   ```bash
   php artisan serve
   npm run dev
   ```

## Web Routes
- `GET /login`, `POST /login`
- `GET /register`, `POST /register`
- `POST /logout`
- Resource routes for `documents`:
  - `GET /documents`
  - `GET /documents/create`
  - `POST /documents`
  - `GET /documents/{document}` (download)
  - `GET /documents/{document}/edit`
  - `PUT/PATCH /documents/{document}`
  - `DELETE /documents/{document}`

## API Endpoints
- `GET /api/documents`
- `POST /api/documents` (multipart form-data, include `file`)
- `GET /api/documents/{id}`
- `PUT/PATCH /api/documents/{id}`
- `DELETE /api/documents/{id}`

## Validation Rules
- `title`: required, string, max 255 chars
- `description`: optional string
- `file`: required on create, optional on update, max size `10MB`

## Notes
- Max upload size is `10MB` (`max:10240` KB).
- API responses include:
  - `api_url`
  - `download_url`
- Current implementation detail:
  - Web controller enforces per-user document ownership.
  - API controller currently does not enforce authentication/ownership checks.
