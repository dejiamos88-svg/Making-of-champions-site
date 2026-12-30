# AGENTS.md — Making of Champions WordPress Theme

Guidelines for AI assistants and developers working inside `making-of-champions/`.

## Architecture

- **Theme type:** Pure Full Site Editing (FSE) WordPress block theme.
- **Target compatibility:** WordPress 7.2 (`theme.json` schema `https://schemas.wp.org/wp/7.2/theme.json`, `version: 3`), PHP 8.2+.
- **Minimum required:** WordPress 6.7+.
- **Editing model:** Prioritise native Gutenberg blocks, Site Editor templates (`templates/`), template parts (`parts/`), block patterns (`patterns/`), and `theme.json` style tokens.
- **Frontend stack:** Plain vanilla CSS and JavaScript only. No bundler, build step, npm packages, or CSS/JS frameworks unless explicitly approved.

## Hard Guardrails

- **Do not** modify WordPress core files.
- **Do not** modify other installed themes (`ipsum`, `twentytwentythree`, `twentytwentyfour`, `twentytwentyfive`).
- **Do not** install or activate plugins without explicit approval.
- **Do not** hardcode site copy, navigation links, URLs, contact details, or other editable content inside PHP files or templates where WordPress blocks/settings should control it.
- **Do not** build unrequested pages or sections ahead of approval (e.g., wait for explicit approval before building the homepage).
- **Do not** introduce build tools (`package.json`, Vite, Webpack, Sass, Tailwind, Composer) without explicit approval.

## Directory Responsibilities

| Path | Purpose |
| --- | --- |
| `style.css` | WordPress theme metadata header only; no layout styles here. |
| `functions.php` | Minimal bootstrap that loads modular files from `inc/`. |
| `theme.json` | Single source of truth for design tokens (colours, typography, spacing, layout), global styles, and `templateParts` registration. |
| `inc/` | Modular PHP setup (`setup.php`, `enqueue.php`, `patterns.php`). One responsibility per file. |
| `templates/` | FSE HTML block templates (e.g., `index.html`, and future `front-page.html`, `page.html`, `single.html`, `archive.html`, `404.html`). |
| `parts/` | Reusable FSE HTML template parts (`header.html`, `footer.html`). |
| `patterns/` | Auto-registered PHP Gutenberg block pattern files with standard WordPress pattern headers. |
| `styles/` | Optional `theme.json` style variations. |
| `assets/css/` | Vanilla CSS (`main.css` for frontend, `editor.css` for Gutenberg editor). Only for styling `theme.json` cannot express natively. |
| `assets/js/` | Plain vanilla JavaScript (`main.js`, deferred). Progressive enhancement only. |
| `assets/images/` | Theme-bundled images and static graphics. Prefer the WordPress Media Library for editable content imagery. |
| `assets/fonts/` | Self-hosted web fonts referenced in `theme.json`. |
| `assets/icons/` | Theme-level SVG icons and marks. |
| `AGENTS.md` | Project instructions and engineering guardrails for agents and contributors. |
| `PROJECT_STATUS.md` | Current phase, completed work, decisions, and pending next steps. |

## Coding Conventions

- **PHP:** Use `declare(strict_types=1);`, guard direct access with `if ( ! defined( 'ABSPATH' ) ) { exit; }`, prefix functions/constants with `moc_` / `MOC_`, escape all output, use text domain `making-of-champions`, and follow WordPress coding standards.
- **Design tokens:** Always reference `var:preset|...` inside block JSON attributes and `var(--wp--preset--...)` inside CSS/HTML styles. Never scatter raw hex values or ad-hoc spacing values across templates or stylesheets.
- **Block markup:** Keep HTML templates and template parts strictly valid against Gutenberg block serialization rules to prevent "Attempt Block Recovery" errors.
- **Dynamic vs. static:** Prefer dynamic core blocks (`core/site-title`, `core/navigation`, `core/query`, `core/post-title`, `core/post-excerpt`, etc.) inside templates and parts.
- **Asset enqueuing:** Use `moc_asset_version()` (`filemtime()` cache-busting) in `inc/enqueue.php`, and load scripts with `'strategy' => 'defer'`.

## Verification Checklist

After any change:

1. Validate `theme.json` is strict, valid JSON with no trailing commas or syntax errors.
2. Verify every `core/template-part` slug matches both `parts/<slug>.html` and `theme.json`'s `templateParts`.
3. Confirm no edits leaked outside `making-of-champions/`.
4. Test PHP syntax (when PHP CLI is available) and inspect the Site Editor / frontend in Local for block recovery warnings or console errors.
5. Update `PROJECT_STATUS.md` when completing a milestone or changing decisions.
