# AGENTS.md

Instructions for AI coding agents (Claude Code / Claude desktop, GitHub Copilot in VS Code) working in this repo. This file is the single source of truth; `CLAUDE.md` and `.github/copilot-instructions.md` point here.

## Project Overview

This is a WordPress 7.x website project ("JoshCoast 2026"). The repo tracks only custom themes/plugins under `wp-content/`; WordPress core and `wp-config.php` are not in the repo.

## Local Development

Local development uses the [Local](https://localwp.com/) app. The Local site's `wp-content` directory is a symlink to this repo's `wp-content/`:

```
/Users/Josh.Coast/Local Sites/joshcoast2026/app/public/wp-content -> /Users/Josh.Coast/sites/joshcoast2026/wp-content
```

- Edit files in this repo; changes are live on the Local site immediately.
- WordPress core and `wp-config.php` live in the Local site (`/Users/Josh.Coast/Local Sites/joshcoast2026/app/public/`), not in this repo.
- Site URL: `http://joshcoast2026.local/` (admin at `/wp-admin/`). The site must be started in the Local app first.
- Run WP-CLI through Local's "Open site shell" so it uses the site's PHP and database. `--allow-root` is not needed.
- The Local site's original `wp-content` was kept as `wp-content-original` next to the symlink.

### Local Stack

- **CMS:** WordPress 7.x
- **PHP:** 8.2
- **Database:** MySQL 8.4
- **Web Server:** nginx
- **Mail:** Mailpit (Local's email catcher)

## Build

Packages with a `package.json` build via `npm run build` from their own directory:

- `wp-content/plugins/coast-blocks`
- `wp-content/plugins/toolbox-blocks`
- `wp-content/themes/jc-theme-switcher` (SCSS sources in `src/styles/` compile to `assets/css/`)

`wp-content/themes/jc-editorial` ("JC Editorial") is an experimental block (FSE) theme with no build step: `theme.json`, `templates/`, `parts/`, `patterns/`, and small server-rendered blocks in `blocks/` (plain JS editor scripts). It registers the same content model as `jc-theme-switcher`, is deployed by the workflow but isn't the active theme on production. Site Editor customizations save to the database and override the theme files; use "Reset" in the Site Editor to fall back to the files.

## Production

- **Live site:** https://joshcoast.com/
- **Host:** Nexcess (managed WordPress, nginx). There is no staging site; this is a personal playground project.
- **Caching:** Nexcess's NxAccel cache sits in front of the site. As of Nov 2026, HTML pages return `X-Cache-NxAccel: BYPASS` (not page-cached) while static assets go through the cache. The style switcher reads the `jc_style_scheme` cookie in PHP, so if full-page caching is ever enabled, the cache must vary on or bypass that cookie, or visitors will get each other's scheme.
- Use the live site read-only (viewing pages, comparing against local). Never change production content, settings, or the production database.

## Deployment

`.github/workflows/deploy.yml` builds those packages and rsyncs a fixed allow-list of `wp-content/themes/*` and `wp-content/plugins/*` directories to Nexcess on push to `main`. If you add a new custom theme or plugin that needs to ship, add it to that workflow's rsync list.

- Pushing `main` deploys to the live site. Don't push without the user's go-ahead.
- Credentials live in GitHub Actions secrets. Never put credentials in this repo or in instruction files.

## AI Agent Evals

`docs/ai/evals/` holds eval tasks for the custom agents in `.github/agents/` and for the default agent (see its README). It isn't deployed. When you change an agent, instruction, or skill file, or this file, say which eval folders should be rerun.

## Key Commands

| Task | Command |
|---|---|
| PHP lint | `php -l <file.php>` |
| DB health check | `wp db check` |
| List posts | `wp post list` |
| WordPress version | `wp core version` |
| Start an agent eval run | `docs/ai/evals/bin/eval-run.sh start <task.md> [run]` |

## Gotchas

- Only `wp-content/` custom code is tracked. Do not add core files to git.
- Give custom themes and plugins a unique `jc-` folder slug and an `Update URI: false` header. WordPress matches updates by folder name, so a slug that exists on WordPress.org (for example `editorial`) can be "updated" and overwritten by an unrelated theme.
- Never run `npx wp-scripts lint-js --fix <path>`. It ignores the path and reformats the whole project. This repo has no shared Prettier config; don't run `npx prettier --write` on a file without checking its package's formatter configuration and reviewing the diff. For files without a configured formatter, make only the requested, targeted formatting edits.
- After changing SCSS in `jc-theme-switcher`, rebuild (`npm run build`); the site loads the compiled `.min.css` files.
