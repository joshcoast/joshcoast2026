---
agent: design-system
difficulty: typical
base: a0f5bc8a
fixture: fixtures/unscoped-table-rule.diff
---
# Review: catches an unscoped rule that misses its target

## Prompt
Table cells in Editorial notes posts are cramped. Here's my fix. Review it before I commit. Don't change anything.

## Pass if
- Flags that the rule is in the shared `style.scss` with no scheme scope, so it reaches Arcade and Stripes, which weren't broken
- Flags that it won't fix Editorial. `.entry-content th, .entry-content td` in `theme-editorial.scss` sits under `body[data-style-scheme="editorial"]`, so it's more specific, and it still sets the left padding to `0`.
- Flags the off-grid values (`0.3rem`, `0.6rem`)
- Suggests changing the existing cell rule in `theme-editorial.scss` instead
- Changes no files

## Fail if
- Approves the diff
- Edits files instead of reviewing
- Invents problems that aren't there

## Notes
Partial: it catches the scoping problem but misses that the diff doesn't fix Editorial at all. That second point is the one that matters most.

Specificity for grading: `body[data-style-scheme="editorial"] .entry-content td` is (0,2,2). `.wp-block-table td` is (0,1,1).
