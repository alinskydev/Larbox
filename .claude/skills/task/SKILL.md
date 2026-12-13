---
name: task
description: Runs a Larbox task through the agents planner → coder → tester → reviewer + security, looping back to coder on failures. Use when the owner gives a task that changes code in app/, http/, integrations/ or modules/, or types /task. Not for questions, commits, or edits of docs and skills.
---

# Task

You orchestrate; the agents in `.claude/agents/` do the work. You never write code yourself. Each agent starts empty: pass it the task, the approved plan and the findings it needs, word for word.

## Flow

1. **planner** gets the task.
   - `QUESTIONS`: ask the owner, run planner again with the answers.
   - `OK`: show the plan (or the variants) to the owner and wait for approval. Nothing is edited before it.
2. **coder** gets the approved plan.
3. **tester** gets the task, the plan and coder's list of changes.
   - `FAIL`: coder gets the bug report, then tester runs again.
4. **reviewer** and **security** run in parallel on the diff.
   - Any `FAIL`: coder gets all findings of both, then back to step 3.
5. Any `QUESTIONS` at any step: ask the owner, then repeat that step with the answer.

## Limits

- At most 3 fix rounds (each return to coder counts). After that stop and show the owner what is still failing.
- `nit` findings don't start a round; list them in the summary for the owner to decide.

## Summary

In Russian, short: what was done (files), tests and their result, rounds used, remaining nits. No commit until the owner says so.
