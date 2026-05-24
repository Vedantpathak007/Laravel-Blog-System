# Blog System

A Laravel blog management system with categories, tags, blog posts, admin panel routing, and a default user model.

## Features

- Blog posts with title, slug, writer name, publish date, short description, description, featured image, category, and author.
- Category management with unique slugs.
- Tag management with many-to-many blog tagging.
- Admin panel route support (`/admin`).
- Default Laravel authentication-ready user model.

## Requirements

- PHP 8.1 or newer
- Composer
- Node.js and npm
- MySQL / MariaDB / PostgreSQL / SQLite

## Setup Instructions

1. Clone the repository:
   ```bash
   git clone <your-repo-url> blog-system
   cd blog-system/blog-system
   ```
2. Install PHP dependencies:
   ```bash
   composer install
   ```
3. Install JavaScript dependencies:
   ```bash
   npm install
   ```
4. Copy the example environment file:
   ```bash
   cp .env.example .env
   ```
5. Generate the application key:
   ```bash
   php artisan key:generate
   ```
6. Configure your database settings in `.env`.
   Example for MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=blog_system
   DB_USERNAME=your_user
   DB_PASSWORD=your_password
   ```
7. Run database migrations:
   ```bash
   php artisan migrate
   ```
8. Start the application:
   ```bash
   npm run dev
   php artisan serve
   ```

## Local URLs

- Frontend: `http://127.0.0.1:8000`
- Admin panel: `http://127.0.0.1:8000/admin`

## Database Migration / SQL File

- Laravel migration files are available in `database/migrations/`.
- SQL schema export is available in `database/schema.sql`.

## GitHub Upload Instructions

If you have not yet pushed this project to GitHub, add a remote and push:

```bash
cd blog-system/blog-system
git init
git add .
git commit -m "Initial commit"
git branch -M main
git remote add origin https://github.com/<your-username>/<your-repo>.git
git push -u origin main
```

## Notes

- This project folder is located at `blog-system/blog-system` within the workspace.
- Update `.env` database values before running migrations.
- Add Category and Tags first, then proceed with adding Blogs

