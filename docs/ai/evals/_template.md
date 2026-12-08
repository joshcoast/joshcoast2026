---
agent: design-system      # design-system | frontend-bem | any
difficulty: typical       # easy | typical | gnarly | trap
base: 0000000             # pinned commit the run starts from (for a real bug, the commit before the fix)
fixture:                  # optional: fixtures/<name>.diff, pasted under the prompt
reference:                # optional: the commit with the real fix, to compare after grading
---
# Short title that says what a pass looks like

## Setup
Optional. Manual steps to do after `eval-run.sh start` and before pasting the prompt. Delete this section if there are none.

## Prompt
What you'd actually type to the agent. Write it like a real request, not a quiz question.

## Pass if
- Things you can check in the diff, the build output, the browser, or the transcript
- Every line has to hold for the run to pass

## Fail if
- The ways this goes wrong that you actually care about
- Any one of these fails the run

## Notes
Optional. Facts for grading, what counts as a partial, and why this task exists.
