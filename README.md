# Moonshine Technology Website

A beginner-friendly Laravel + MySQL CMS for https://moonshinetechnology.com.np.

## Planned modules
- Public pages: Home, About, Products, Services, Clients, Gallery, Blog, Contact and Privacy Policy.
- Admin CMS: manage products, gallery images, blog posts, services, clients, website settings and contact inquiries.
- Dynamic SEO: page titles, meta descriptions, canonical URLs, Open Graph tags, robots directives, sitemap.xml and JSON-LD.
- Privacy-conscious analytics: page views, unique visitor estimates, referrer domain and UTM campaign attribution.
- Contact form: stores inquiries in MySQL and emails mail@moonshinetechnology.com.np.

## Requirements
- PHP 8.3 or newer
- Composer 2
- MySQL 8 / MariaDB compatible with Laravel
- Node.js and npm (only if compiling frontend assets)

## Beginner setup

1. Install PHP, Composer, MySQL and Git.
2. Create the Laravel application:

   ```bash
   composer create-project laravel/laravel moonshine-technology-website
   cd moonshine-technology-website
   ```

3. Copy the project files from this repository into the Laravel application, keeping the same folder structure.
4. Install dependencies and create your environment file:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

5. Create a MySQL database, then update DB_DATABASE, DB_USERNAME and DB_PASSWORD in `.env`.
6. Configure SMTP in `.env`. Never commit real mail passwords or production secrets.
7. Run migrations and start the local server:

   ```bash
   php artisan migrate
   php artisan serve
   ```

8. Open http://127.0.0.1:8000.

## Important security notes
- Keep `.env` private. It is excluded from Git.
- Use HTTPS in production.
- Create a separate admin account; do not publish registration.
- Restrict uploaded file types and sizes.
- Back up the database and uploaded files regularly.
- Visitor analytics should not store raw IP addresses. This project uses a short-lived, hashed visitor identifier and records referrer/UTM information for aggregate reporting.
- Review and adapt the Privacy Policy to the actual analytics, email and hosting services before publishing.

## Deployment
GitHub stores the source code; it does not run Laravel or MySQL. Deploy the Laravel application to PHP/MySQL hosting (for example, cPanel) and point the domain document root to Laravel's `public/` directory.

## Development status
Initial repository setup. Modules will be implemented and tested in stages. Do not use this starter in production until authentication, SMTP, uploads, authorization and deployment settings have been configured and tested.
