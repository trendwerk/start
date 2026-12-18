# Start

WordPress starter project for custom theme development with Composer, Vite, Tailwind CSS, Prettier and Deployer.

Code style: `~/Repositories/docs/conventions.md`.

## Essentials

- **Package managers:** Composer (PHP), npm (frontend)
- **Build:** `npm start` (install + Vite) | `npm run dev` (Vite) | `npm run build`
- **Format:** `npm run format` (Prettier, including PHP classes; templates are excluded, because Prettier removes the semicolon from `<?= $title; ?>`)
- **Install:** copy `.env.example` to `.env`, copy `auth.json.example` to `auth.json`, then `composer install` and `npm install`
- **Local:** webroot `web`; `WP_HOME` e.g. `https://www.start.test`
- **Config:** `application.php` and `.env` (no `config/environments/*.php`)
- **Custom code:** Theme `web/wp-content/themes/theme/` only. Plugins, WordPress core and core language packs are Composer-managed (`web/wp-content/plugins/`, `web/wp/`, `web/wp-content/languages/` root). Plugin translations from WP-CLI (`web/wp-content/languages/plugins/`) are committed. Custom theme translations live in `web/wp-content/themes/theme/languages/`.
- **Namespace:** `Theme\` (plugins under `Theme\Plugins\`)
- **Styles:** Tailwind v4 (Vite, `@tailwindcss/vite`), entry point `web/wp-content/themes/theme/styles/theme.css`
- **Scripts:** `web/wp-content/themes/theme/scripts/theme.js` (Vite)
