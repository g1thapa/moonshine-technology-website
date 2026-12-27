# Website CMS administrator guide

## First administrator setup

1. Put the application in your local development environment or staging subdomain.
2. Copy `.env.example` to `.env` and set database and SMTP credentials privately.
3. Set `ADMIN_NAME`, `ADMIN_EMAIL` and a unique `ADMIN_PASSWORD` of at least 12 characters in the private `.env` file.
4. Run:

   ```bash
   php artisan migrate
   php artisan db:seed --class=AdminUserSeeder
   php artisan storage:link
   ```

5. Remove the plaintext `ADMIN_PASSWORD` value from `.env` after the account has been created.
6. Open `/admin/login` and sign in.

## Manage website content

- **Products:** Admin → Products → Add Product. Enter the title, URL slug, category, description, features (one per line), featured image, demo URL and SEO fields. Publish only after reviewing the public detail page.
- **Services:** Admin → Services. Add the service name, summary and full description.
- **Clients and projects:** Admin → Clients or Projects. Only publish verified client references and approved descriptions.
- **Testimonials:** Admin → Testimonials. Obtain permission before publishing a person's name, role or quotation.
- **Blog / News:** Admin → Blog / News. Add the article title, summary, full text, category, image and publish date.
- **Gallery:** Admin → Gallery manager. Upload up to 20 images per batch. Add descriptive alt text, category and sort order.
- **Website settings:** Admin → Website settings. Update company contact details, WhatsApp, office addresses, working hours, social links and default SEO information.
- **Contact inquiries:** Admin → Contact inquiries. Review messages and update their status as you respond.
- **Website analytics:** Admin → Website analytics. Reports include only visitors who accepted the analytics consent notice.

## Roles

- **Super administrator:** full access, including creation and management of other administrator accounts.
- **Editor:** access only to the modules selected by the super administrator.

Only a super administrator can manage administrator accounts. Keep at least one active super administrator. The system prevents disabling or demoting the last active super administrator and prevents an administrator from disabling their own account.

## Image upload rules

Product, article and gallery images accept JPG, PNG or WebP, up to 4 MB per image. SVG and executable files are not accepted. Ensure `storage/app/public` is writable and run `php artisan storage:link`.

## Before publishing

- Preview content on desktop and mobile.
- Check title, spelling, phone numbers and URLs.
- Add meaningful image alt text.
- Set a clear SEO title and meta description.
- Confirm that the canonical URL is correct.
- Do not publish confidential client data or personal information without permission.
- Test email delivery and contact inquiry storage.
