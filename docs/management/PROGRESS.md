# Progress

Copy of the last run of `php .agents/skills/flow-pm/progress.php`. When they differ, the script is right.

Updated: 31 December 2026. **Client side: 111 of 117 points, 95%.**

| Milestone | Points done | Progress |
| --- | --- | --- |
| M1. Account pages | 30 of 30 | 100% |
| M2. Demo controls | 10 of 10 | 100% |
| M3. Fix what gets in the way of a demo | 5 of 5 | 100% |
| M4. Rx product, not counting the finished modal | 18 of 18 | 100% |
| M5. After delivery | 12 of 14 | 86% |
| M6. Supporting pages | 4 of 4 | 100% |
| M7. Final check | 0 of 2 | 0% |
| M8. Edge cases, if there is time | 0 of 2 | 0% |
| Done before this list | 32 of 32 | 100% |

## Updates

Shown on `/project`, newest first. One plain entry for each log entry the owner should know about: what is finished and what it
means. Do not name AI agents or models, and leave proof, files and review details in the log.

- 31 December 2026: The account now shows how much of each product is left as a clear bar, with a smaller refill card that says when to order. Pictures look the same on every page (TASK-075, 076, 077 and 078).
- 31 December 2026: Prescription refills now need a doctor's approval. Each approval covers one order, and a reported problem stops it at once, even at checkout (TASK-035).
- 30 December 2026: The check-in page is finished and accepted. Clients can share their progress or report a concern, and see their earlier check-ins (TASK-032).
- 30 December 2026: The final check is now shorter, because each page is already tested when it is built. The total went from 112 to 110 points.
- 30 December 2026: The full Rx flow was tested from the first click to the order. All 42 paths work, with three minor points to review (TASK-027).
- 30 December 2026: The Rx product part is finished. The modal passed its keyboard and screen reader check, the documents are up to date, and the screenshots were accepted (TASK-028, 029 and 030).
- 30 December 2026: Log in at Rx checkout needed no extra work. A guest cannot reach checkout with an Rx product (TASK-026).

## Log

Newest first: date, task, result, and where the proof is.

- 31 December 2026: TASK-075, 076, 077 and 078, picture edges, product rows, refill card and preview groups, completed. Built by Claude. The code review passed after fixes, and the owner accepted the UI. Proof in TASKS and `docs/reviews/`.
- 31 December 2026: TASK-035, the refill approval for prescription products, completed. Built by Claude. The code review passed after one correction, and the owner accepted the UI. Proof in TASKS and `docs/reviews/`.
- 31 December 2026: TASK-075, 076, 077 and 078 added at the owner's request and built by Claude. They are In Review. The total went from 110 to 117 points, so 93% became 87%. No work was lost. Proof in TASKS.
- 30 December 2026: TASK-032, the check-in page, completed. Built by Claude, with the section Your Check-ins added at the owner's request. The code review passed after one correction, and the owner accepted the UI. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: the final check made smaller, with the owner's OK, because earlier tasks already check the same things. TASK-041, screenshots, keyboard and focus, removed: each UI task has these in its own criteria. TASK-040 is now a short walk of at most five main flows. The total went from 112 to 110 points, so 82% became 84%. No work was finished by this.
- 30 December 2026: TASK-027, the walk through the Rx flow, completed. All 42 paths pass, without a code change. Three minor points for the owner. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: TASK-028, the keyboard and screen reader names of the Rx modal, completed without a fault. TASK-030, the Rx documents, completed. TASK-029, the Rx screenshots, completed, and the owner accepted them, so M4 is done. All by Claude, without a code change. Proof in TASKS.
- 30 December 2026: TASK-026, the log in at Rx checkout, closed as already covered, so M4c is done. No code change: a guest cannot have an Rx product at checkout. Proof in TASKS.
- 30 December 2026: TASK-024, the recommended Rx product in the cart, completed on the first attempt. Built by Codex. All 12 criteria are met and the code review passed without findings. The owner accepted the UI. TASK-070 closed with it. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: TASK-023, the doctor's decision in the shop, completed after one correction, so M4b is done. Built by Codex. All 14 criteria are met and the code review passed. The owner accepted the UI. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: TASK-022, the doctor's decision in the account, completed on the first attempt. Built by Claude. All 12 criteria are met and the code review passed without findings. The owner accepted the UI. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: TASK-021, the sample decision rule, completed on the first attempt. Built by Codex. All 11 criteria are met and the code review passed without findings. The owner accepted the UI. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: TASK-036 and 033, the renewal page and its new round, completed. Built by Claude on `rr-task-033`, with the new `file-upload` component from `main`. The code review passed after one correction, and the owner accepted the UI. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: TASK-031, follow-up states on the product card, completed on the first attempt. Built by Claude beside TASK-017. The code review passed without findings, and the owner accepted the UI. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: TASK-017, 018 and 019, the Rx product in the assessment, completed on the first attempt, so M4a is done. Built by Codex. All 12 criteria are met and the code review passed without findings. The owner accepted the UI. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: TASK-020, 037, 038 and 039 completed, so M6 is done. The privacy link on `/register` was added, the code review passed, and the owner accepted the UI. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: TASK-015, consultation booking, completed. Built by Claude. All 12 criteria are met and the code review passed, with one minor finding fixed. The owner accepted the UI. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: TASK-020, 037, 038 and 039 built by Claude at the owner's direct request, and merged. They are In Review: the code review and the owner's OK are still open, and TASK-039 still needs the privacy link on `/register`. Proof in TASKS.
- 30 December 2026: TASK-074, preview states of the assessment, log in, register, forgot password and contact pages, completed on the first attempt. Built by Codex with effort high. The code review passed with one minor finding, which the owner accepted. The owner accepted the UI. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: TASK-073, preview states of the shop, cart and checkout, completed. Built by Codex with effort high, after the spec got one missing file. The code review passed. Claude fixed an older fault that broke the product pages on PHP 8.x. The owner accepted the UI. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: TASK-009, preview switcher and the account states, completed on the first attempt. Built by Codex with effort high. Claude made the text smaller and fixed three small points after the review. The owner accepted the UI. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: TASK-001, 003, 004, 005 and 006 completed, so M3 is done. They were built and merged earlier from other chats. The review passed with two minor findings open, and the owner accepted the UI. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: TASK-014, Doctor has a question, completed. Built by Claude. The code review passed after one correction, and the owner accepted the UI. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: previews of the states of every page planned, at the owner's request. TASK-009 was rewritten, and TASK-073 and 074 added 4 points, so 48% became 46%. No work was lost. Plan in `docs/design/PREVIEW-STATES.md`.
- 30 December 2026: TASK-013, assessment result page, completed. Built by Claude. The owner accepted the UI. The prescription product is in the list of products, at the owner's request. Proof in TASKS and `docs/reviews/`.
- 30 December 2026: TASK-008, product state helper, completed on the first attempt. Built by Codex with effort high. Proof in TASKS and `docs/reviews/`.
- 29 December 2026: TASK-025 completed. Log Out already removed prescription products since TASK-071. Proof in TASKS.
- 29 December 2026: at the owner's request in chat, without a task: equal set cards on the product and cart pages, the product questions in the information cards, a new prescription modal, and new borders and close buttons on overlays. Commit fcd1cb8.
- 29 December 2026: TASK-007, 011, 012, 016, 071 and 072 completed. The owner accepted the UI, and the code review passed after two corrections. Proof in TASKS and `docs/reviews/`.
- 29 December 2026: Claude built the orders, assessments, prescriptions and profile pages and the account menu. TASK-007, 012, 016, 071 and 072 are In Review with TASK-011, and wait for the owner. Proof in TASKS.
- 29 December 2026: tasks got new sizes, a model and an effort, at the owner's request. The total went from 97 to 105 points, so 33% became 30%. No work was lost. TASK-071 and 072 then added 3 points. TASK-007 now comes before TASK-012, and TASK-036 before TASK-031.
- 29 December 2026: the owner rejected the look of TASK-011. The page was rebuilt and is back In Review. The UI/UX reviewer was removed: only the owner judges UI.
- 29 December 2026: TASK-011, account home, completed after one correction. Proof in TASKS and `docs/reviews/`.
- 29 December 2026: tasks put in a new order for a mockup, with the account pages first. TASK-070 was split from TASK-024.
- 29 December 2026: the page `/project` was added, at the owner's request.
- 29 December 2026: agent workflow set up, and the task files from `flows/` moved to TASKS. No task was built.
