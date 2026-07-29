# Orina Law P.C. Website

Laravel website and content-management system for Orina Law Professional Corporation. The public site presents two connected practice areas:

- Privacy and compliance counsel for businesses and organizations.
- Immigration representation for individuals and families.

The privacy and compliance landing page is the website home page. Visitors can reach both practice areas from the global desktop and mobile navigation, footer, About page, and consultation controls.

## Product capabilities

### Public website

- Privacy and compliance landing page at `/`.
- Immigration overview and service pages.
- Privacy, regulatory, healthcare, AI governance, cybersecurity preparedness, and technology-contract pages.
- Subscription plan comparison with four desktop columns and expandable feature lists.
- Combined About page covering both practices.
- Legal resources library containing built-in and administrator-published resources.
- Managed public pages created through the CMS.
- Responsive desktop and mobile navigation exposing both practice areas.
- Accessible keyboard controls, focus states, reduced-motion support, responsive imagery, and consultation drawers.

### Consultation intake

The shared consultation drawer supports:

- Immigration consultation requests.
- Privacy and compliance consultation requests with additional organization, industry, data, plan, and urgency fields.

Submissions are:

1. Validated with `StoreConsultationRequest`.
2. Protected by a honeypot and five-requests-per-minute throttle.
3. Sanitized against a safe rich-text allowlist.
4. Persisted in `consultation_submissions` for dashboard reporting.
5. Emailed to the configured practice recipients.

Submitting a form does not create an attorney-client relationship. Visitors must not submit confidential, privileged, sensitive, or time-critical information.

### Administration and CMS

The authenticated `/admin` area uses role and permission controls supplied by Spatie Laravel Permission.

Available administration modules include:

- Dashboard metrics for total and new consultations.
- Six-month consultation activity graph.
- Privacy/compliance versus immigration submission breakdown.
- Recent consultation-submission table.
- Drawer-based resource creation and editing.
- Resource publication, image upload, and deletion.
- Drawer-based page creation and editing.
- Page publication, content/image management, and deletion.
- Administrative user management.

Published resource records appear in the public Resources library. Published page records are available through their generated public slug.

## Technology

- PHP 8.3+
- Laravel 13
- Laravel Pennant
- Spatie Laravel Permission
- Laravel Breeze
- Blade
- Tailwind CSS 3
- Alpine.js
- Quill
- Vite 8
- PHPUnit 12

## Local installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=RolesAndPermissionsSeeder
npm run build
php artisan serve
```

For the combined development server, queue, logs, and Vite workflow:

```bash
composer dev
```

Create the storage symlink before serving administrator-uploaded images:

```bash
php artisan storage:link
```

## Environment configuration

Configure normal Laravel application, database, cache, session, queue, filesystem, and mail values in `.env`.

### Site access

The current review-site password is:

```text
Nimebarikiwa@2026
```

Configure it with:

```dotenv
SITE_ACCESS_PASSWORD="Nimebarikiwa@2026"
```

When this value is present, all web routes except the access form are protected by the session-based review gate. Attempts are throttled to six per minute. An empty value disables the gate for local automation.

The review password is a staging convenience, not a replacement for HTTPS, authenticated administration, secure hosting, or network-level access controls. Rotate it before broader distribution.

### Consultation recipients

Values may contain comma-separated addresses:

```dotenv
CONTACT_IMMIGRATION_EMAILS="immigration@orinalaw.com,intake@orinalaw.com"
CONTACT_PRIVACY_EMAILS="privacy@orinalaw.com,compliance@orinalaw.com"
```

If no valid recipient exists for a practice, the visitor receives a safe unavailable message and the configuration problem is reported.

### Outbound email

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_SCHEME=tls
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS="website@orinalaw.com"
MAIL_FROM_NAME="Orina Law P.C."
```

Use an approved encrypted mail service and authorized recipient mailboxes because consultation requests may contain personal information.

### Initial administrator

The `SuperAdminSeeder` reads:

```dotenv
SUPER_ADMIN_NAME="Super Administrator"
SUPER_ADMIN_EMAIL="admin@example.com"
SUPER_ADMIN_PASSWORD="use-a-strong-unique-password"
```

Then run:

```bash
php artisan db:seed --class=SuperAdminSeeder
```

## Important routes

| Method | Path | Purpose |
|---|---|---|
| GET | `/` | Privacy and compliance home page |
| GET/POST | `/site-access` | Review-site access |
| POST | `/consultation-request` | Validate, store, and email a consultation |
| GET | `/immigration/*` | Immigration overview and services |
| GET | `/privacy-compliance/*` | Privacy and compliance services |
| GET | `/subscription-plans` | Subscription plan comparison |
| GET | `/resources` | Public legal resources |
| GET | `/resources/{slug}` | Published managed resource |
| GET | `/pages/{slug}` | Published managed page |
| GET | `/admin` | Insights dashboard |
| GET | `/admin/resources` | Resource management |
| GET | `/admin/pages` | Page and image management |
| GET | `/admin/users` | Administrative user management |

## Main implementation locations

- `routes/web.php` — public routes and published content.
- `routes/admin.php` — authorized administration routes.
- `app/Http/Middleware/RequireSitePassword.php` — review-site access gate.
- `app/Http/Middleware/EnsureAudienceExperience.php` — practice context handling.
- `app/Http/Controllers/ConsultationController.php` — intake persistence and email.
- `app/Http/Controllers/Admin/` — dashboard and CMS controllers.
- `app/Models/ConsultationSubmission.php` — persisted intake records.
- `app/Models/Resource.php` — managed resources.
- `app/Models/ContentPage.php` — managed public pages.
- `app/Support/SanitizesRichText.php` — HTML allowlist sanitization.
- `resources/views/components/public/header.blade.php` — global practice navigation.
- `resources/views/components/public/consultation-drawer.blade.php` — adaptive intake form.
- `resources/views/admin/` — dashboard and drawer-based management screens.
- `config/contact.php` — practice email recipients.
- `config/site-access.php` — review password configuration.
- `config/site-images.php` — curated public imagery.

## Database

Important application tables include:

- `users`
- Spatie roles and permissions tables
- `features`
- `resources`
- `content_pages`
- `consultation_submissions`

Run migrations after every deployment:

```bash
php artisan migrate --force
```

## Testing and quality checks

```bash
SITE_ACCESS_PASSWORD= php artisan test
vendor/bin/pint --dirty
npm run build
git diff --check
```

Tests cover public pages, practice navigation, consultation routing and sanitization, site access, authentication, resource/page publishing, CMS authorization, and dashboard intake visibility.

## Deployment checklist

1. Configure `APP_ENV`, `APP_URL`, database, secure cookies, and HTTPS.
2. Configure or rotate `SITE_ACCESS_PASSWORD`.
3. Configure the approved mail transport and both recipient lists.
4. Configure the super administrator securely.
5. Run migrations and permission seeders.
6. Create the public storage symlink.
7. Run the full test suite and production frontend build.
8. Confirm image-upload permissions and backup policy.
9. Test both consultation drawers with non-sensitive sample data.
10. Verify desktop, tablet, and mobile navigation.
11. Review privacy notice, disclaimer, retention, RBAC, and mailbox access.
12. Obtain written approval before production publication.

## Security and legal notes

- Do not commit production database, mail, or administrator credentials.
- Restrict access to the administration area and use strong unique passwords.
- Uploaded content is sanitized before public rendering.
- Consultation data must be retained, accessed, and deleted according to approved firm policy.
- Website information is general information and not legal advice.
- Representation begins only after conflict review, licensing and scope approval, and a signed engagement agreement.
