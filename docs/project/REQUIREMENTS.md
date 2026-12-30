# Requirements

The behavior the site must have is written in `flows/*.md`, under Rules and States. This file lists which flows are in scope
and what is not decided. Do not copy rules here, and do not add a requirement the owner has not confirmed.

| Area | Source |
| --- | --- |
| The whole loop for a client | `flows/client-journey.md` |
| Assessment | `flows/assessment.md` |
| Prescription products | `flows/rx-product.md` |
| Cart, checkout and payment | `flows/cart-drawer.md` |
| After delivery | `flows/follow-ups.md` |
| Clinic side | `flows/dashboard-operations.md` |
| Accessibility, code and design rules | `AGENTS.md`, `DESIGN.md` |

## Not decided

Moved from the old task files. These are not requirements until the owner decides.

- Should the mockup preview the messages a client gets, such as order confirmed, doctor replied, order shipped and follow-up due?
- How does a client cancel an order, or ask for the 14-day return?
- What does a client see when a payment fails? In the mockup, every payment works.
- Should the flows cover the profile page, order history and forgot password? The pages exist, but the flows do not mention them.
- Each flow document also lists its own open questions.

## Copy to improve

- "You will hear from us within 24 hours" does not say how. Name the channel: WhatsApp, email or the account.
- The account step says "Assessment complete" at 100%, but the answers are not sent yet. "Last step" is clearer.
- "Our doctor picked these products for you" gives no doctor's name and no reason. The care plan message should.
- `/register` says "you agree to our Privacy Policy" without a link to it.

## Out of scope for the mockup

- A real database, payment, email or log in, and legal work.
- Cart: a notice when stock drops, a message to the doctor, and analytics.
- Rx: a real doctor's dashboard, reminder emails, identity checks, refills outside TASK-035, and analytics.
