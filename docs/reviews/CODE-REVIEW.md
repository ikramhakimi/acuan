# Code reviews

Newest first. Added by the master agent from the report of the `code-reviewer` agent.

```text
## TASK-014 · 30 December 2026 · Passed after one correction

Reviewed: `.agents/runs/TASK-014/attempt-2/task.diff`, by the `code-reviewer` agent. Claude built it.

- Major, fixed: the browser cut a pasted reply at 1,000 characters without a word, so the error never showed.
- Minor, fixed: a care plan could show a review date before the client's reply. One line was too long.
- Note: after an error the browser empties the photo field, so the client chooses the photo again. The page does not say so.
- Note: with a form over 8 MB, PHP 8.2 on MAMP prints its own warning above the page, because `display_startup_errors` is on. PHP 7.4 does not.

## TASK-000, attempt 1 · date · Passed or Changes required
Reviewed: path to task.diff
Findings: [Blocker | Major | Minor] file:line, problem, fix
Criteria: each one, met or not, with evidence
Not checked:
```

## TASK-013, attempt 2 · 30 December 2026 · Passed

Reviewed: `.agents/runs/TASK-013/attempt-2/task.diff`, after the prescription product moved into the list of products.

- No findings. The master ran the checks that reading cannot prove.
- Note: a few new lines are longer than 120 characters.

## TASK-013, attempt 1 · 30 December 2026 · Changes required, then fixed

Reviewed: `.agents/runs/TASK-013/attempt-1/task.diff`. The master checked the fixes on the local site.

- Major, fixed: the prescription came before the products, against the spec.
- Minor, fixed: an expired prescription looked current, WhatsApp was not named on screen, and a sample note did not match the answers.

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
