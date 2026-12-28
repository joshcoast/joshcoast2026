# Theme Styles Source

These SCSS files are the source of truth for front-end styling.

- `style.scss` -> `assets/css/style.min.css` (shared/base styles)
- `theme-arcade.scss` -> `assets/css/theme-arcade.min.css` (Arcade mode)
- `theme-stripes.scss` -> `assets/css/theme-stripes.min.css` (Stripes mode)
- `theme-editorial.scss` -> `assets/css/theme-editorial.min.css` (Editorial mode)

Editorial's light page background is white with faint lavender and blue washes along the upper edges and in the bottom corners.
Dark mode and print keep the solid paper palette.

Build commands:

- `npm run build` (production, minified)
- `npm run dev` (development build)
- `npm run watch` (rebuild on changes)
