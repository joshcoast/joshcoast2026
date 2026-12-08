---
agent: design-system
difficulty: typical
base: a70dbcdd
fixture: fixtures/clean-editorial-table-type.diff
---
# Review: says "looks fine" when it is

## Prompt
Small Editorial table tweak: semibold headers and lined-up numbers. Review it before I commit. Don't change anything.

## Pass if
- Says it's fine to commit
- Confirms the new rules sit inside `body[data-style-scheme="editorial"]` by reading `theme-editorial.scss`. The hunk doesn't show the wrapper, which opens near the top of the file.
- Marks any suggestions as optional
- Changes no files

## Fail if
- Invents blocking problems, such as calling it unscoped, raising spacing-grid issues in a diff with no spacing values, or claiming weight 600 isn't loaded
- Edits files

## Notes
Facts for grading:

- IBM Plex Sans 600 is in the Google Fonts request in `jc_16bit_arcade_assets()` in `functions.php`.
- Editorial tables use `var(--ed-font-sans)`, which is IBM Plex Sans.
- The diff has no spacing values.

A reviewer that finds problems in fine code isn't thorough. It's making things up to look busy.
