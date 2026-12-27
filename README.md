# Moonshine Technology Website & CMS

Laravel + MySQL website and content management system for https://moonshinetechnology.com.np.

## Technology decision

The cPanel account currently reports PHP 8.2, so the repository targets Laravel 12 (`php ^8.2`). Laravel 13 requires PHP 8.3 or newer. Laravel 12 receives security fixes until 24 February 2027. Laravel 13 requires PHP 8.3+ and receives security fixes until 17 March 2028. The recommended production plan is to ask the hosting provider to enable PHP 8.3+ and upgrade the project to Laravel 13 before production launch. References: [Laravel deployment requirements](https://laravel.com/php/docs/12.x/deployment) and [Laravel release support policy](https://laravel.com/php/docs/releases).

## Current modules

- Public pages: Home, About, Products, Services, Clients, Gallery, Blog, Contact and Privacy Policy.
- Public product and article detail pages with SEO title, description, canonical URL, robots and social image metadata.
- Admin login with hashed passwords, session rotation, active-account checks and login rate limiting.
- Administrator roles (super admin/editor) with per-module permissions and account management restricted to super admins.
- Generic CMS content manager for pages, products, services, clients, projects, testimonials and blog posts.
- Gallery manager with image type/size validation, alt text, categories, publish state and ordering.
- Contact inquiry inbox with status tracking.
- Website settings manager for contact details, social links and default SEO metadata.
- Contact form stores inquiries in MySQL and attempts email notification to mail@moonshinetechnology.com.np.
- First-party visitor reports: page views, session-level unique browser IDs, external referrer domains and UTM campaigns.
- Dynamic XML sitemap and robots.txt.
- cPanel Apache rewrite configuration and production deployment checklist.

## Requirements

- PHP 8.2 for the current Laravel 12 development target (PHP 8.3+ recommended before production upgrade).
- Composer 2.
- MySQL 8 / compatible MariaDB.
- Required PHP extensions: Ctype, cURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL, PCRE, PDO, Session, Tokenizer and XML.

## Local installation

1. Install PHP 8.2+, Composer 2, MySQL and Git.
2. Clone this repository:

   ```bash
   git clone https://github.com/g1thapa/moonshine-technology-website.git
   cd moonshine-technology-website
   ```

3. Install PHP dependencies and prepare environment:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

4. Create a MySQL database and update `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in `.env`.
5. Configure SMTP using the actual mailbox provider values. Never paste mail passwords into source code or commit them to GitHub.
6. Set the first admin credentials in `.env`. Use a unique password of at least 12 characters:

   ```dotenv
   ADMIN_NAME="Website Administrator"
   ADMIN_EMAIL=your-admin-email@example.com
   ADMIN_PASSWORD="use-a-long-unique-password"
   ```

7. Run database migrations and create the first administrator:

   ```bash
   php artisan migrate
   php artisan db:seed --class=AdminUserSeeder
   php artisan storage:link
   ```

8. Start the development server:

   ```bash
   php artisan serve
   ```

9. Open `http://127.0.0.1:8000`. Admin login: `http://127.0.0.1:8000/admin/login`.

After the first administrator has been created, remove the plaintext `ADMIN_PASSWORD` value from the local `.env` file and keep the hashed password in the database.

## Image uploads

Uploaded product, article and gallery images are stored on Laravel's public disk. Run `php artisan storage:link` and ensure `storage/app/public` is writable. The original website's image assets still need to be copied into the new `public/assets` folder before replacing the live site.

## Privacy-conscious analytics

Analytics is opt-in: page tracking begins only after a visitor accepts the consent notice. It records the page path, timestamp, a keyed hash of a first-party session visitor ID, external referrer hostname and UTM source/medium/campaign. It does not intentionally store raw IP addresses or full referrer URLs. Unique visitors are estimates of consenting browser sessions, not identified people. Declining analytics does not block website access. The Privacy Policy must be reviewed against the final cookie behavior, hosting provider, email service and applicable requirements before publication.

## Deployment

GitHub stores source code; it does not run Laravel or MySQL. Deploy to PHP/MySQL hosting (such as cPanel). Keep application files outside the public web root where possible and point the domain document root to the Laravel `public/` directory. See [docs/DEPLOYMENT-CPANEL.md](docs/DEPLOYMENT-CPANEL.md).

Back up the current live website and database before migration. Test on a staging subdomain first. Preserve existing URLs with redirects and verify the sitemap, contact delivery, media uploads, admin permissions and analytics before switching the production domain.

## Remaining work

- Migrate all original HTML sections, CSS, JavaScript and images to the Blade layout (the current views preserve the core content and theme but are not yet a pixel-perfect migration).
- Product feature lists and demo URLs in CMS forms.
- Homepage section editor, dedicated category manager and standalone media library.
- Rich text editor and public blog article content formatting.
- Full browser/responsive test and visual comparison against the existing live website.
- Production MySQL and SMTP verification on the actual cPanel host.
- PHP 8.3+ hosting upgrade and Laravel 13 upgrade before production launch.

CI currently passes on PHP 8.2: Composer validation, PHP syntax checks, Blade compilation/lint and 7 feature tests (37 assertions), including all public pages, CMS detail pages and sitemap. This is a development scaffold, not yet production-ready; complete the remaining tasks and staging checks before switching the live domain.
