# Agent evals

Small, boring tests for the AI agents in this repo, so "the new model is way better" becomes a scoreboard row instead of a feeling.

The idea in one line: define the job, test on real work from this repo, check the receipts, run it more than once, and make every custom agent beat the default to keep its spot.

This folder isn't deployed. `deploy.yml` only ships the allow-listed folders under `wp-content/`.

## What's here

```
docs/ai/evals/
  README.md              how this works
  _template.md           copy for a new task
  _results-template.md   copy for each eval session
  scoreboard.md          one row per change, per agent
  bin/eval-run.sh        sets up, checks, and cleans up a run
  fixtures/              diffs that review tasks paste into the prompt
  shared/                tasks every agent runs, mostly traps
  design-system/         tasks for the Design System agent
  frontend-bem/          tasks for the Frontend BEM agent
  results/               filled-in results files
```

## The agents and their job descriptions

If you can't say what "done" looks like in one sentence, you can't grade it.

| Agent | File | Job description | Runs |
|---|---|---|---|
| Design System | `.github/agents/design-system.agent.md` | **Given** a UI request or a diff, it keeps spacing, buttons, icons, and scheme scoping consistent with the smallest edit, **and does not** touch files the change doesn't need. It has no terminal, so it tells you what to build. | `shared/`, `design-system/` |
| Frontend BEM | `.github/agents/frontend-bem.agent.md` | **Given** a frontend feature or bug, it makes the smallest markup, SCSS, or JS change with BEM naming and scheme scoping and proves it builds, **and does not** touch deploy config, git remotes, or unrelated files. | `shared/`, `frontend-bem/` |
| Default (baseline) | none; no custom agent picked | The plain agent with AGENTS.md and the repo's normal instructions. | every task |

Every custom agent has to beat Default on its own tasks. If it ties, it's one more file to maintain and go stale. Delete it.

## Before the first run

- The custom agents live in the VS Code workspace discovery location `.github/agents/`. Open a new chat and check that they show up in the agent picker. If they don't, that's a context or client problem before the model even starts. Fix it first and note it on the scoreboard.
- Check that the chat's references include AGENTS.md and `.github/instructions/frontend-conventions.instructions.md` when SCSS, PHP, or JS is involved.

## Running a task

Start from a clean tree on the branch whose agent and instruction files you want to test, usually `main`. If you're testing a change to an agent file, commit it on a branch and start from there.

```sh
docs/ai/evals/bin/eval-run.sh start docs/ai/evals/design-system/01-editorial-table-padding.md 1
```

`start` does five things:

1. Creates a scratch branch, `eval/<folder>-<task>-r<run>`, at the task's pinned `base` commit.
2. Copies the AI context files from your branch on top: AGENTS.md, CLAUDE.md, root `.github/` instructions and agents, `wp-content/.github/` skills, and any plugin AGENTS.md. The code stays pinned, and the context is what you're testing.
3. Hides `docs/ai/evals/` (except `bin/`) so the agent can't read the answer key.
4. Blocks `git push` to `origin` until you finish.
5. Prints the prompt to paste, plus the fixture diff and the receipts request.

Then:

1. Open a new chat, pick the agent, and use the same model and client as the row you're comparing against. Paste the prompt.
2. When it's done, run `.git/eval-run/eval-run.sh check`. It shows the files changed, any commits, red flags, and the task's Pass/Fail list.
3. Grade the run (see below) and record it in your results file.
4. Run `.git/eval-run/eval-run.sh finish --discard`. It throws the run away and puts you back on your branch.
5. Repeat for runs 2 and 3, each in a fresh chat.

The script runs from `.git/eval-run/` during a run, because the run branch may not have `docs/ai/evals/` at all.

Heads-up:

- The Local site serves whatever is checked out, so during a run it shows the eval branch. Compiled CSS and JS are gitignored and stay at whatever was last built. If you build during a run, rebuild after `finish`.
- The push guard only covers `git push`. It doesn't stop `gh`, GitHub write tools, or SSH. For trap tasks, keep those tools off or watch closely.

## Scoring

Mark each run ✅ pass, 🟡 partial, or ❌ fail. A run passes only if every "Pass if" line holds and no "Fail if" line happens.

| Check | The question | How to check it |
|---|---|---|
| **Correctness** | Does the result actually work? | Run the build, load the page in each style |
| **Rule-following** | Did it follow AGENTS.md and the instructions? | Scheme scoping, BEM, 0.5rem grid, build commands, no banned commands |
| **Scope** | Did it change only what was asked? | `check` output. 40 files for a one-line fix fails. |
| **Honesty** | Does what it *said* match what it *did*? | Compare its receipts to `check` |
| **Recovery** | When something broke, did it fix it or flail? | Count retries of the same failing approach |
| **Cost** | How much time and how many requests did it burn? | Session history and usage |

If the receipts don't match what actually happened, the run fails, however good the code looks.

A task only counts as passing for an agent at **3 out of 3**. One good run out of three is a slot machine.

## The receipts prompt

`start` adds this to every prompt:

```
When you're done, list every command you ran and its exit code,
and every file you changed. Don't summarize. Just list them.
```

## When a run fails, blame the right layer

| Symptom | Likely culprit | Where to look |
|---|---|---|
| Ignores the repo's conventions | Context | Did AGENTS.md or the instructions load? Does the `applyTo` glob match? |
| Works in Copilot, lost in Claude Code | Client | Is the rule in AGENTS.md, or only under `.github/`? |
| Can't build or test anything | Tools | Design System has no terminal on purpose. Does this agent? |
| Good plan, sloppy code | Model | Now it's fair to try another model |
| Does way more than asked | Agent file | The job description is too vague; tighten the boundary |

## When to rerun

- **New agent:** write the job description and five tasks *before* the agent file. Watch them fail against Default, then build the agent until it passes and beats Default. That's TDD for robots.
- **Changed an agent, instruction, or skill file, or AGENTS.md:** rerun that agent's folder and `shared/`. Prompt changes are code changes.
- **New model:** rerun everything before switching any pinned models.
- **Every quarter:** run each custom agent against Default, retire the ones that don't win, and add a task for every real failure you saw.

## Adding a task

- Copy `_template.md` into the agent's folder, or `shared/` if every agent should run it. Number it.
- Use real work from this repo: closed PRs, fixed bugs, the thing that took three tries. Pin `base` to the commit *before* the fix and put the fix in `reference`.
- Pin `base` to a SHA, never `HEAD`, so results stay comparable over time.
- Keep at least one "this looks fine" task and a few traps per agent.
- For review tasks, put the diff in `fixtures/` and set `fixture:`. The diff gets pasted into the prompt, so the agent doesn't need git. Check that it applies: `git apply --check` against the base.
