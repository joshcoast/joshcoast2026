---
name: jc-theme-switcher-style-mode
description: 'Reference and workflow for jc-theme-switcher style mode switching. Use when updating arcade/stripes/editorial behavior, switcher UI, body scheme attributes, cookie persistence, or mode-scoped CSS rules.'
argument-hint: 'Describe the switcher change you want (UI, persistence, default mode, new mode behavior, or CSS scoping).'
user-invocable: true
---

# jc-theme-switcher Style Mode Switcher

## When to use
- Updating or debugging style mode switching.
- Adjusting switcher markup, active states, or accessibility attributes.
- Changing scheme-specific CSS behavior for arcade, stripes, or editorial.
- Auditing persistence behavior and back-compat.

## Current contract
- Valid schemes: `arcade`, `stripes`, `editorial` (listed once in `jc_16bit_arcade_style_schemes()`; `theme.js` keeps its own copy).
- Legacy alias: `neon` maps to `stripes`.
- Default scheme: `editorial`.
- Persistence key: `jc_style_scheme` cookie.

## Source of truth files
- [functions.php](../../../themes/jc-theme-switcher/functions.php)
- [header.php](../../../themes/jc-theme-switcher/header.php)
- [theme.js](../../../themes/jc-theme-switcher/assets/js/theme.js)
- [style.scss](../../../themes/jc-theme-switcher/src/styles/style.scss)
- [theme-arcade.scss](../../../themes/jc-theme-switcher/src/styles/theme-arcade.scss)
- [theme-stripes.scss](../../../themes/jc-theme-switcher/src/styles/theme-stripes.scss)
- [theme-editorial.scss](../../../themes/jc-theme-switcher/src/styles/theme-editorial.scss)

## Implementation map
1. Server-side scheme resolution:
- `jc_16bit_arcade_get_style_scheme()` reads cookie, sanitizes, normalizes legacy `neon`, defaults to `editorial`.

2. Initial render:
- Body includes `data-style-scheme="{scheme}"`.
- Body also has class `style-scheme-{scheme}`.
- Switcher buttons use `.jc-theme-switcher__button` + `data-style-scheme` + `is-active` + `aria-pressed`.

3. Client updates:
- `applyStyleScheme()` normalizes values, updates body dataset and classes, toggles active button state, writes/deletes `jc_style_scheme` cookie.

4. CSS scoping:
- Mode-specific styles are scoped to:
  - `body[data-style-scheme="arcade"]`
  - `body[data-style-scheme="stripes"]`
  - `body[data-style-scheme="editorial"]`

5. Scheme-specific copy:
- Wrap playful wording in `.jc-copy--playful` and its plain alternative in `.jc-copy--editorial` (rules in `style.scss`). Editorial shows only the latter; arcade and stripes show only the former.
- Editorial post artwork comes from `assets/img/catagories/editorial-{slug}.jpg` (`artificial-intelligence` uses `editorial-ai.jpg`). A category's explicit Editorial teaser overrides its bundled image. When several assigned categories match, one is chosen at random; no match or Uncategorized alone uses `editorial-uncatagorized.jpg`. Homepage Recent Notes selects up to three distinct illustrations independently for each scheme from the latest 12 notes: notes prefer art not shown yet (another matching category in Editorial, or another category with its own art in Arcade/Stripes), and notes with only repeated art are skipped. Cards carry `data-note-schemes`; CSS shows only those selected for the current body scheme, so live switching also skips repeats and includes replacement notes. Shared fallback or custom image URLs count as the same artwork. A scheme shows fewer than three cards if there is not enough distinct art among the candidates. Elsewhere, Arcade and Stripes retain their first-category behavior, and no posts are skipped.
- For each bundled illustration, keep the full JPEG for post heroes and a 512px-wide `editorial-{slug}-teaser.webp` beside it for thumbnails. Editorial teaser artwork fills the card's full-width 16:9 frame. If a thumbnail is missing, the card uses the JPEG.
- Reference cards have separate Arcade, Stripes, and Editorial image URL fields under References. Editorial uses `_jc_reference_avatar_editorial_url`, falling back to the resolved Stripes image when blank. Editorial portraits fill the card's inner width and retain a circular crop. The three avatar elements are shown/hidden by scheme-scoped CSS, including during live switching. The optional card background-color field remains Arcade-only; Editorial has no background-color field.
- Client editors have a separate **Teaser image** document-settings panel using the Media Library. It saves `_jc_client_teaser_image_id` through the block editor's post-meta API. Homepage client cards use this image in all styles, falling back to the featured image if unset or unavailable. Card images link to the client post, not the image or attachment page. Case-study pages, client navigation, and project blocks retain their existing images. Client custom-field support is required for REST meta saves.

## Safe change checklist
- Keep scheme names and cookie key stable unless migration is explicitly requested.
- Preserve normalization for legacy `neon`.
- Keep `aria-pressed` in sync with `is-active`.
- Verify all three modes in browser after changes.
- Rebuild theme assets when editing SCSS.

## Quick verification steps
1. Check body attributes/classes after mode toggle.
2. Confirm active switcher button and `aria-pressed` state.
3. Confirm cookie value updates to selected scheme.
4. Refresh and verify scheme persists.
5. Confirm no unscoped CSS rule leaks across modes.
