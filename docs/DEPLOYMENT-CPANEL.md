# cPanel deployment checklist

This project must run as a Laravel/PHP application. GitHub stores source code; it is not the production web host.

## Before deployment
- The current development branch targets Laravel 12 and runs on PHP 8.2. Laravel 12 receives security fixes until 24 February 2027. Before production launch, ask the host to enable PHP 8.3+ and upgrade to Laravel 13, which requires PHP 8.3+ and receives security fixes until 17 March 2028. See the [official Laravel release policy](https://laravel.com/php/docs/releases).
- Confirm the hosting account supports the PHP version required by the selected Laravel release.
- Confirm required PHP extensions (PDO MySQL, Mbstring, OpenSSL, XML, Ctype, JSON, Tokenizer, Fileinfo and cURL) are enabled.
- Create a MySQL database and database user in cPanel.
- Create an SMTP mailbox or use the company's approved SMTP service.
- Take a full backup of the current website files and database.

## Recommended deployment layout
Keep the Laravel application outside the public web root where the hosting plan permits it. Set the domain document root to the Laravel application's `public` directory. If the hosting plan forces the application into `public_html`, follow the host's documented Laravel deployment pattern and ensure `.env`, storage, vendor and application source files cannot be served publicly.

## Environment variables
Set these only on the server, never in Git:
- APP_ENV=production
- APP_DEBUG=false
- APP_URL=https://moonshinetechnology.com.np
- DB_CONNECTION=mysql
- DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
- MAIL_MAILER=smtp
- MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_ENCRYPTION, MAIL_SCHEME
- MAIL_FROM_ADDRESS and MAIL_FROM_NAME
- CONTACT_RECIPIENT=mail@moonshinetechnology.com.np

Do not send mail passwords in chat or commit them to GitHub.

## Release steps
1. Upload/clone the reviewed release to the server.
2. Run `composer install --no-dev --optimize-autoloader`.
3. Set the production `.env` file and generate a secure APP_KEY if this is a new installation.
4. Run `php artisan migrate --force` after taking a database backup.
5. Run `php artisan storage:link` if public uploads are enabled.
6. Run `php artisan config:cache` and `php artisan route:cache`.
7. Test all public pages, contact form delivery, admin access, uploads, sitemap and redirects.
8. Confirm HTTPS and that debug output is disabled.

Never replace the live static site until the Laravel version has been tested on a staging URL or temporary subdomain.
