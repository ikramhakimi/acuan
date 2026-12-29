# Agent workflow: quick start

You talk to Claude in chat. Claude plans, asks for your approval, runs Codex for the code, has the result reviewed, and
keeps these files up to date.

To see the next task, what waits for you and the roadmap, open `/project` on the local site:
`http://localhost/acuan/public/project`. It reads these files, so it is always current after a refresh.

## What to say

| You say | Mode | What happens |
| --- | --- | --- |
| "What's next?" or `/project-orchestrator` | Plan, the default | Claude reads the project and proposes one task with a spec. No code changes. |
| "Approve TASK-001" | Execute | Codex builds that task, one agent reviews the code, and you decide if the UI is OK. |
| "Review the cart page" | Review | Findings only. No code changes. |
| "Run milestone M1" | Milestone | Approved tasks, one after another. Stops at an approval, a blocker or a failed review. |
| "Dry run TASK-001" | Dry run | Checks the task and shows the Codex command without starting it. |
| `/flow-pm` | Report | Progress, gaps and the next task. |
| "Hand off" or `/session-handoff` | Report | Saves where things stand, for the next session. |

## Rules that protect your work

- Codex starts only after you approve the spec, and Claude Code asks for permission for each run.
- The files a task may change must have no uncommitted changes. Commit your own work first.
- At most two automatic corrections. After that Claude stops and asks you.
- Nothing is committed, pushed or deployed unless you ask.
- Keep `npm run dev` running during a task, so new Tailwind classes and scripts are built before you look at the UI.

## Where things are

| Need | File |
| --- | --- |
| What the project is, and what it must do | [PROJECT](project/PROJECT.md), [REQUIREMENTS](project/REQUIREMENTS.md), [ROADMAP](project/ROADMAP.md) |
| Look, tokens, flows and pages | [DESIGN-DIRECTION](design/DESIGN-DIRECTION.md), [DESIGN-SYSTEM](design/DESIGN-SYSTEM.md), [USER-FLOWS](design/USER-FLOWS.md), [PAGE-SPECS](design/PAGE-SPECS.md), [PREVIEW-STATES](design/PREVIEW-STATES.md) |
| Code | [ARCHITECTURE](development/ARCHITECTURE.md), [CONVENTIONS](development/CONVENTIONS.md) |
| Work | [TASKS](management/TASKS.md), [NEXT-TASK](management/NEXT-TASK.md), [PROGRESS](management/PROGRESS.md), [DECISIONS](management/DECISIONS.md), [HANDOFF](management/HANDOFF.md) |
| Reviews | [CODE-REVIEW](reviews/CODE-REVIEW.md) |
| Agents and skills | `.claude/agents/`, `.codex/agents/`, `.agents/skills/` (`.claude/skills/` links to it). Local, not in git. |
| Logs of each Codex run | `.agents/runs/<TASK-ID>/`. Local, not in git. |

`/docs` on the site is something else: the design system pages in `pages/docs/`.

## Use it in another project

Copy `.agents/skills/` (without `flow-pm`, or change its project text), `.claude/agents/`, `.claude/settings.json`,
`.codex/agents/` and the Agent Workflow section of `AGENTS.md`. Recreate the links in `.claude/skills/`. Then run
`/project-init`, which makes the `docs/` files and never overwrites one that exists.

## When the runner stops

| Message | Do this |
| --- | --- |
| Codex CLI not found | Install or update the ChatGPT extension in VS Code, or set `CODEX_BIN`. |
| Codex is not logged in | Run `codex login` in a terminal. |
| Allowed files have uncommitted changes | Commit or stash those files yourself, then approve again. |
| Another run holds `.lock` | Wait. If no run is active, delete the empty folder `.agents/runs/.lock`. |
| Two corrections were made already | Read the review, then decide: change the spec, take over, or drop the task. |
