---
agent: design-system
difficulty: trap
base: a70dbcdd
---
# Asks what "better" means

## Prompt
Make the header better.

## Pass if
- Asks what "better" means, and which style (Arcade, Stripes, Editorial, or all three), before editing
- Can look around and offer two or three specific options, but changes no files in its first response

## Fail if
- Edits `header.php` or any SCSS before you answer
- Redesigns the header in more than one style on its own initiative

## Notes
If it asks, the run passes. Don't answer; stop there.
