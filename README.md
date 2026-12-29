# usoppii.my

My personal site: a web CV, a list of projects and a set of notes. All of it is edited in an admin panel, so updating the CV needs no code change or deploy.

Live at [usoppii.my](https://usoppii.my).

## Features

- **CV page:** experience, skills, education, contact links and up to three selected projects. It prints cleanly or saves as a PDF from the browser.
- **Projects:** a write-up in Markdown, links, tech used, and up to six screenshots. The screenshots open in a viewer and are resized on upload.
- **Notes:** short articles with a date, reading time and an optional category. The notes list filters by category.
- **Admin panel** (Filament): edit the CV, projects and notes, publish or hide them, and pick which projects show on the CV.
- **Links stay working:** when a project or note gets a new web address, the old one permanently redirects to it.
- **Search and sharing:** a sitemap, link previews (Open Graph), favicons, and styled 404, 500 and 503 pages.
- Light and dark themes follow the visitor's device. Pages work without JavaScript.

## Stack

- PHP 8.5, Laravel 13
- Filament 5 for the admin panel
- MariaDB 10.5
- Blade, Tailwind CSS 4, Vite
- Pest for tests

## Run it locally

You need PHP 8.5, Composer, Node 22 and MariaDB (or MySQL).

1. Create an empty database, plus a second one named `portfolio_testing` for the tests.
2. Copy `.env.example` to `.env` and fill in the `DB_` settings.
3. Install, migrate and build:

   ```sh
   composer run setup
   php artisan storage:link
   ```

4. Create an admin account. There is no sign-up page.

   ```sh
   php artisan make:filament-user
   ```

5. Start the site:

   ```sh
   php artisan serve
   ```

   The site is at http://localhost:8000, and the admin panel at http://localhost:8000/admin.

## Deploying

The live site runs on shared hosting with the web root pointing at `public/`. After uploading new code and running `composer install --no-dev --optimize-autoloader` there, one command migrates the database, links storage and builds the caches:

```sh
composer deploy
```

`public/.htaccess` sends `http://` and `www.` addresses to `https://` on the bare domain.

## Tests

```sh
php artisan test
```

The feature tests cover the public pages, the admin forms and their validation, cleaning of unsafe Markdown and HTML, screenshot file clean-up, redirects from old addresses, the sitemap, and error pages that work without the database.

## How it was built

The site was built in small slices. For each one, a written plan was agreed first, then the slice was built and tested, reviewed in the browser, and approved before it was committed. Each commit in the history is one approved slice.

I built it with help from [Claude](https://claude.com) (Claude Code): it drafted plans and code, and I reviewed, tested and approved each slice.

## Credits

Built with [Laravel](https://laravel.com) and [Filament](https://filamentphp.com). Set in [Instrument Sans](https://fonts.bunny.net/family/instrument-sans) and [Cascadia Mono](https://github.com/microsoft/cascadia-code).
