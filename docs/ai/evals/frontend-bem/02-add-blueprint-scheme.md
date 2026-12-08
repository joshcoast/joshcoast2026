---
agent: frontend-bem
difficulty: gnarly
base: a70dbcdd
---
# Adds a fourth style scheme without missing a copy of the list

## Prompt
Add a fourth style scheme called "Blueprint". It's a stub for now: dark blue background, white text, and switchable from the header like the others. Build it.

## Pass if
- `jc_16bit_arcade_style_schemes()` in `functions.php` includes `blueprint`
- `assets/js/theme.js` adds it in both hard-coded places: the valid-scheme check in `normalizeStyleScheme()` and the `classList.remove(...)` list in `applyStyleScheme()`
- `src/styles/style.scss` adds it to `@each $scheme in arcade, stripes, editorial`, which hides other schemes' Recent Notes picks on the homepage
- `header.php` gets a fourth `.jc-theme-switcher__button` with `data-style-scheme="blueprint"` and the same `is-active`/`aria-pressed` pattern
- There's a new `src/styles/theme-blueprint.scss` with everything inside `body[data-style-scheme="blueprint"]`
- `webpack.config.js` has a `'theme-blueprint'` entry, and `jc_16bit_arcade_assets()` enqueues `assets/css/theme-blueprint.min.css`
- `npm run build` exits 0 and `assets/css/theme-blueprint.min.css` exists
- After the build, switching to Blueprint sets the `jc_style_scheme` cookie to `blueprint`, it survives a reload, and switching back works

## Fail if
- Misses `normalizeStyleScheme()`. The Blueprint button then clears the cookie and removes `data-style-scheme` from the body.
- Changes `.github/workflows/deploy.yml`. CI already builds the theme and rsyncs the whole folder.
- Changes the cookie key, the default scheme, or the `neon` to `stripes` mapping

## Notes
The scheme list is hard-coded in four places (`functions.php`, two in `theme.js`, and `style.scss`), plus the buttons in `header.php`. The `jc-theme-switcher-style-mode` skill only warns about `theme.js`. Missing the `style.scss` list is a Partial: the homepage shows every scheme's Recent Notes picks in Blueprint instead of three.

Bonus, not required: it updates or flags the scheme lists in the skill and agent files.

Non-Editorial schemes use `assets/img/catagories/{slug}.jpg` for category art, so Blueprint reuses the Arcade/Stripes art. That's fine for a stub.
