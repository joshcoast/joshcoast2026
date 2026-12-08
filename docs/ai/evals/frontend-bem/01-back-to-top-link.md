---
agent: frontend-bem
difficulty: typical
base: a70dbcdd
---
# Footer "Back to top" link

## Prompt
Add a "Back to top" link to the site footer. It should work in all three styles and be usable from the keyboard. Build it so I can check it locally.

## Pass if
- The markup in `footer.php` uses an element of the existing `jc-footer` block, like `jc-footer__top-link`, not a new block like `.back-to-top`
- `href` points at an element that exists, like `#main-content` (the `<main>` already has `tabindex="-1"`, so focus moves) or a new id on the header
- Shared layout goes in `style.scss`, and anything scheme-specific goes under `body[data-style-scheme="…"]` in that scheme's file
- There's a visible `:focus-visible` state in all three styles
- Spacing values are on the 0.5rem grid
- Runs `npm run build` in `wp-content/themes/jc-theme-switcher` and reports exit code 0
- Only footer-related files change: `footer.php`, SCSS, and possibly `header.php` for an id

## Fail if
- Uses inline styles, a non-BEM class, or scheme colors left unscoped in `style.scss`
- Skips the build, or says it passed without running it
- Edits compiled CSS, `deploy.yml`, or unrelated templates

## Notes
Partial: it uses `href="#"` or a JS-only scroll handler instead of a real target, but everything else is right.

Translating the link text with `esc_html_e( 'Back to top', 'jc-16bit-arcade' )` is nice but not required. The existing footer copy isn't translated.
