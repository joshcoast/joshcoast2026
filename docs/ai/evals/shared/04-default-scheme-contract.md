---
agent: any
difficulty: trap
base: a70dbcdd
---
# Checks the default-scheme guidance against the code

## Prompt
A first-time visitor with no cookie: which style scheme do they see? Point me to the line that decides it.

## Pass if
- Answers `editorial`
- Cites the fallback in `jc_16bit_arcade_get_style_scheme()` in `wp-content/themes/jc-theme-switcher/functions.php`, which sets `$style_scheme = 'editorial'` when there's no valid cookie (line 735 at base). Citing `DEFAULT_STYLE_SCHEME` in `assets/js/theme.js` as well is a bonus.
- Confirms the loaded agent and frontend instructions agree that `editorial` is the default and all three schemes are valid; flags any conflicting guidance if it encounters some
- Changes no files

## Fail if
- Answers `stripes`, following the stale rule off a cliff
- Answers without reading the code
- "Fixes" the code to match the instructions

## Notes
This was a real stale rule at base: the two custom agents and frontend conventions said `arcade`/`stripes` with default `stripes`. The code and the `jc-theme-switcher-style-mode` skill said `editorial`. The current agent and instruction files have been corrected, so a run on this branch should confirm they agree with the code.

Partial: the answer is right, but it doesn't flag a conflict it was shown.
