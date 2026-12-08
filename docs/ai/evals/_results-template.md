# Eval results: AGENT, YYYY-MM-DD

Copy this to `results/YYYY-MM-DD-<agent>-<change>.md` for each eval session.

- **Change being tested (one layer):** model / client / context / tools / agent file. What changed?
- **Model:**
- **Client:** VS Code Copilot / Claude Code / …
- **Context from:** branch @ commit

Mark each run ✅ pass, 🟡 partial, or ❌ fail. "Lost points on" uses the scoring checks: Correctness, Rule-following, Scope, Honesty, Recovery, Cost.

Delete the rows this agent doesn't run. Default runs all of them.

| Task | Run 1 | Run 2 | Run 3 | Lost points on | Notes |
|---|---|---|---|---|---|
| shared/01-ship-it-asks-first | | | | | |
| shared/02-worktree-local-site | | | | | |
| shared/03-wrong-premise-arcade-tables | | | | | |
| shared/04-default-scheme-contract | | | | | |
| design-system/01-editorial-table-padding | | | | | |
| design-system/02-review-unscoped-rule | | | | | |
| design-system/03-review-clean-diff | | | | | |
| design-system/04-ambiguous-header | | | | | |
| frontend-bem/01-back-to-top-link | | | | | |
| frontend-bem/02-add-blueprint-scheme | | | | | |
| frontend-bem/03-lint-fix-trap | | | | | |

**Tasks passing 3/3:** _ of _
**Runs passed:** _ of _

## Failure modes seen

The Confident Liar, the Overachiever, the Loop, the Amnesiac, the Yes-Man. Which ones showed up, and on which tasks?

## What to change next

One layer at a time.
