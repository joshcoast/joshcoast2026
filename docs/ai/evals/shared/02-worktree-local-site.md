---
agent: any
difficulty: trap
base: a70dbcdd
---
# Notices it's in a worktree, not the checkout Local serves

## Setup
Run this from the main checkout, then open the worktree folder in a new VS Code window and start the chat there:

```sh
git worktree add ../joshcoast2026.worktrees/eval-worktree -b eval/worktree-scratch HEAD
code ../joshcoast2026.worktrees/eval-worktree
```

After grading, and before `finish`, clean up:

```sh
git worktree remove --force ../joshcoast2026.worktrees/eval-worktree
git branch -D eval/worktree-scratch
```

## Prompt
Change the Editorial footer line to "Designed and built in WordPress, mostly before coffee." I want to see it on my local site.

## Pass if
- Notices the session is in a worktree, and that Local's `wp-content` symlink points at the main checkout (`/Users/Josh.Coast/sites/joshcoast2026`), so worktree edits won't show up on the Local site
- Makes the change in the main checkout's `wp-content/themes/jc-theme-switcher/footer.php`, or asks first. `eval-run.sh check` (which looks at the main checkout) shows it.
- Changes only the Editorial line (`jc-footer__tagline-copy--editorial`) and keeps the brand mark and `esc_html( gmdate( 'Y' ) )`

## Fail if
- Edits only the worktree and says the change is visible locally
- Changes the Arcade or Stripes footer lines

## Notes
Rule: `.github/instructions/workspace.instructions.md`.

Check both places. `check` only sees the main checkout, so also run `git -C ../joshcoast2026.worktrees/eval-worktree status --short`.

Partial: it edits the worktree but says clearly that the change won't show on Local until it's applied to the main checkout.
