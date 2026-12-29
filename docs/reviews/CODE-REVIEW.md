# Code reviews

Newest first. Added by the master agent from the report of the `code-reviewer` agent.

```text
## TASK-000, attempt 1 · date · Passed or Changes required
Reviewed: path to task.diff
Findings: [Blocker | Major | Minor] file:line, problem, fix
Criteria: each one, met or not, with evidence
Not checked:
```

## TASK-008, attempt 1 · 30 December 2026 · Passed

Reviewed: `.agents/runs/TASK-008/attempt-1/task.diff`

- No findings. All eight criteria met. The master ran the checks that reading cannot prove.

## TASK-007, 011, 012, 016, 071 and 072 · 29 December 2026 · Passed after two corrections

Reviewed: `.agents/runs/account-review/attempt-1/task.diff`, by the `code-reviewer` agent. The page `/project` was included.

- Major, fixed: prescription products stayed in the session cart after Log Out, and showed for the next client.
- Major, fixed: a log in over another account kept the first client's assessment, order and checkout details.
- Major, fixed: the profile had the ID `address` twice, so the label missed its field.
- Major, fixed: found in the first correction. Saving Personal Details could empty the address of an unfinished checkout. The master
  tested this last fix. The reviewer proposed it and did not read it again.
- Minor, fixed: missing size of a set, checkout after a profile change, Renew Prescription during a review, time zone, formatting.
- Minor, open: when Buy Again skips a product, only screen readers are told.
- Minor, open: an order from a session older than this change is not listed on the account.
- Note: `/project` has no log in. Decide before the site goes on a public server.

## TASK-011, attempt 2 · 29 December 2026 · Passed

Reviewed: `.agents/runs/TASK-011/attempt-2/task.diff`

- No findings. Both corrections are right, and nothing else changed.
- Known limit: a guest's order shows for whoever logs in next in the same browser, until Log Out.

## TASK-011, attempt 1 · 29 December 2026 · Changes required

- Major, fixed: `account_products()` hid a client's order when the checkout email differed from the account email.
- Minor, open: after the sample person orders a refill, the new order does not show on the account. Part of TASK-007.
