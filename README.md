# usoppii.my

My personal site: a web CV, a list of projects and a set of notes. All of it is edited in an admin panel, so updating the CV needs no code change or deploy.

Live at [usoppii.my](https://usoppii.my).

## Features

- **CV page:** experience, skills, education, contact links and up to three selected projects, with an official photo that swaps to a casual one on hover or tap. It prints cleanly or saves as a PDF from the browser.
- **Projects:** a write-up in Markdown, links, tech used, and up to six screenshots. The screenshots open in a viewer and are resized on upload.
- **Notes:** short articles with a date, reading time and an optional category. The notes list filters by category.
- **Admin panel** (Filament): edit the CV, projects and notes, publish or hide them, and pick which projects show on the CV. A dashboard shows what's published and what's left to fill in; lists have filters, search and View on site links. It can live on its own subdomain.
- **Draft switch:** while the site is a draft, visitors see a Coming soon page, and the signed-in owner sees the real site with a Draft bar.
- **Links stay working:** when a project or note gets a new web address, the old one permanently redirects to it.
- **Search and sharing:** a sitemap, favicons, and styled 404, 500 and 503 pages. Link previews (Open Graph) show a project's first screenshot, the owner's photo, or a card drawn on the fly with the page title.
- **Security:** HTTPS only, browser security headers, cleaned Markdown and HTML, and signed card addresses.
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

`public/.htaccess` sends `http://` and `www.` addresses to `https://` on the bare domain, and adds the browser security headers.

To put the admin panel on its own subdomain, point that subdomain at the same `public/` folder and add to `.env`:

```sh
ADMIN_DOMAIN=admin.example.com
SESSION_DOMAIN=.example.com
```

After updating packages, `composer audit` checks them for known security problems.

## Tests

```sh
php artisan test
```

The feature tests cover the public pages, the admin forms and their validation, cleaning of unsafe Markdown and HTML, screenshot and photo file clean-up, redirects from old addresses, the sitemap, error pages that work without the database, what visitors see while the site is a draft, the admin domain redirects, and the signed link-preview card.

## How it was built

The site was built in small slices. For each one, a written plan was agreed first, then the slice was built and tested, reviewed in the browser, and approved before it was committed. The plans live in a private working guide. Most commits in the history are one approved slice each; a few are small fixes that followed.

I built it with help from [Claude](https://claude.com) (Claude Code): it drafted plans and code, and I reviewed, tested and approved each slice.

## Credits

Built with [Laravel](https://laravel.com) and [Filament](https://filamentphp.com). Set in [Instrument Sans](https://github.com/Instrument/instrument-sans); code uses the device's own monospace font.

## Licence

The code is under the [MIT licence](LICENSE). The Instrument Sans font files in `resources/fonts` keep their own [SIL Open Font License](resources/fonts/OFL.txt). The CV, projects, notes and photos shown on the live site aren't part of this repository.
