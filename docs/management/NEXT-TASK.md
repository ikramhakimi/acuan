# Next task

- Task: TASK-013
- Title: Assessment result page
- Prepared: 30 December 2026, at commit 769bd8f

Built by Claude (claude-opus-5-6, effort high), not by the runner. The code reviewer is an agent that did not write it.

## Goal

A client opens one assessment and reads what the doctor decided, and what to do next: follow the care plan, take the doctor's
advice, or start again after the assessment was closed.

## Current behavior

- `/account/assessments` (`pages/site/account-assessments.php`) lists each assessment as a card, with the note, the products and the
  answers. There is no page for one assessment.
- An assessment is only `none`, `pending` or `reviewed`: `assessment_status()` in `pages/site/data/account.php:323`. A reviewed one is
  always a care plan.
- Every client sees two demo assessments, A-1042 and A-0871. Both are care plans with a prescription.
- The overview and the empty cart say "picked products" for every reviewed assessment.

## Required change

1. New page `/account/assessments/{number}`, in the account page shell with the account menu. "Back to Assessments" leads to the list.
2. An assessment has an outcome, with the words of the States table in `flows/assessment.md`:

   | Outcome | Status label | Content, in this order | Next step |
   | --- | --- | --- | --- |
   | None yet | With our doctor | When they will hear from us, then the answers | Wait. No button |
   | `plan` | Reviewed | Doctor's message, products with the prescription product last, then the answers | Add to Cart on each product |
   | `advice` | Doctor's advice | Doctor's message, how to reach the clinic, then the answers | Message Us on WhatsApp, and Visit the Clinic to `/contact` |
   | `closed` | Closed | Why it closed and that they can start again, then the answers | Start Again, to the assessment |

3. A care plan shows only the parts it has. The prescription product is in the list of products, at the owner's request on
   30 December 2026: Add to Cart while the prescription is active, the dosage, and a link to the prescription.
   The doctor's message is only in the first card. A product they already ordered says so, as today.
4. Closed says that the doctor had a question and we did not hear back in 14 days. Never "No Reply", and never a reproach.
5. While a sent assessment is with the doctor, Start Again leads to that one, because a new one would replace it.
6. The list keeps its cards and the empty message below. Each card gets one button, See Result, or See Assessment while it is with the
   doctor. It replaces See Prescription there, because the result page has it.
7. Two more demo assessments, older than the present ones, so every client can open each outcome: one `advice` and one `closed`. The
   doctor's messages are sample text in plain words, without a diagnosis.
8. An assessment sent in this session has the outcome in `$_SESSION['assessment']['outcome']`. When it is missing or unknown, it is
   `plan`, as today. TASK-009 will set it.
9. Only a `plan` picks products. For `advice` and `closed`, the overview and the empty cart do not say that products were picked.
10. An unknown number gives the 404 page. A guest goes to log in.

## Allowed files

- `pages/site/account-assessment.php` new, the result page
- `pages/site/account-assessments.php` the button on each card
- `pages/site/partials/account-page.php` parts that both pages use
- `pages/site/data/account.php` the list of assessments, one by its number, and the outcome
- `pages/site/data/account-sample.php` outcomes and the two demo assessments
- `pages/site/account.php` the text of the assessment card
- `pages/site/partials/cart-empty.php` the text after a review without products
- `src/routes.php` one route

## Do not change

- The questions, the 60-second review, sending answers, and the prescription rules
- The look and order of the present cards on the list, and the demo cards on the other pages
- Components, tokens, CSS files and JS
- Doctor has a question (TASK-014), booking a consultation (TASK-015) and the decision rule (TASK-021)

## Acceptance criteria

1. From the list, a client opens each of the four demo assessments and returns with Back to Assessments.
2. A care plan shows the doctor, the date, the message and only the parts it has. See Prescription opens that prescription, and Add to
   Cart puts the product in the cart.
3. Doctor's advice offers WhatsApp and the clinic visit, and no product.
4. Closed offers Start Again, which opens the assessment. While one is with the doctor, it opens that one instead.
5. An assessment sent now shows With our doctor, and after 60 seconds the care plan, on the same address.
6. With the outcome set to `advice` or `closed` in the session, the overview and the empty cart do not mention picked products.
7. An unknown number gives a 404, a guest goes to log in, and one client cannot open an assessment that another client sent.
8. Every client still sees the demo cards on the list, with the empty message below when they have none of their own.
9. Each state is clear without color, the page works with a keyboard, and nothing overflows at 1440px and 390px.

## Checks

- Claude: PHP 7.4 and 8.3 `-l` on each changed file, criteria 1 to 8 on the local site, screenshots of each state at 1440px and 390px.
- Code reviewer: the diff against this spec.
- Owner: the look of each state, from links in the chat. No agent judges it.

## Questions

None. The page uses only classes that are already in the compiled CSS, or a build is asked for.
