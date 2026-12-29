# Client journey

Adapted on 28 December 2026 from the Wireland flows (`client-journey-simple.md` and `client-journey.md`).
The Wireland flow is the target, with the improvements listed below. The current site covers only the first part of it.
Dashed steps in the diagrams are planned.

## Goal

Someone who buys or asks for advice always knows what happens next: a doctor's answer, a delivery, a check-in or a refill.
Hair growth takes months, so a delivery starts the care. It does not end it.

## Entry points

- Everyday products: the shop, a product page or the cart drawer. See [Cart drawer](cart-drawer.md).
- Rx products: an Rx card or product page. See [Rx product](rx-product.md).
- Not sure what to buy: Start Free Assessment, anywhere on the site. See [Assessment](assessment.md).
- Returning clients: `/account`, or a WhatsApp message from the clinic.

## Flow

### Choosing a product

Clients who want an Rx product or advice get a doctor's care plan before they order.

```mermaid
flowchart TD
  visit[Visit the site] --> choose{What do they need?}
  choose -->|Rx product or advice| assessment[Free assessment]
  assessment --> review[Doctor's review]
  review -->|Care plan| purchase[Order placed]
  choose -->|Everyday product| purchase
  purchase --> delivered[Delivered]
  classDef planned stroke-dasharray:5 4
  class delivered planned
```

### After delivery

The clinic team contacts the client after the product's interval, which defaults to 23 days.

```mermaid
flowchart TD
  delivered[Delivered] --> follow_up_ops[Clinic team follow-up]
  follow_up_ops -->|No reply| retry[Retry clinic follow-up]
  follow_up_ops -->|Needs Doctor| follow_up_doctor[Doctor follow-up]
  follow_up_ops -->|Going Well| refill[Next supply options]
  follow_up_doctor -->|Going Well| refill
  follow_up_doctor -->|Review Again or no reply| retry_doctor[Retry doctor follow-up]
  classDef planned stroke-dasharray:5 4
  class delivered,follow_up_ops,retry,follow_up_doctor,refill,retry_doctor planned
```

Each team tries up to three times, three days apart, before closing with no reply.
For Review Again, the doctor chooses 7, 14 or 30 days.

### The next supply

An everyday product can be reordered immediately, while an Rx refill needs a check-in and approval.

```mermaid
flowchart TD
  refill{Next supply?} -->|Not Yet| follow_up_ops[Contact on the chosen date]
  refill -->|Rx product| checkin[Client check-in]
  checkin --> approval{Doctor approves refill?}
  approval -->|Approved| purchase[New order placed]
  approval -->|Needs Renewal| assessment[Free assessment]
  refill -->|Everyday product| purchase
  classDef planned stroke-dasharray:5 4
  class refill,follow_up_ops,checkin,approval planned
```

### How the cycle works

1. **Choose.** Everyday products go straight to the cart. Rx products need a doctor's recommendation first.
2. **Order.** Checkout, payment and the confirmation work as a mockup.
3. **Delivery starts the clock.** Each product in the order gets its own follow-up. See [Follow-ups](follow-ups.md).
4. **Follow-up.** The clinic team asks how it is going, and passes problems to a doctor.
5. **Refill.** An everyday product can be ordered again at once. An Rx product needs a check-in and a doctor's approval.
6. **The next order starts the loop again**, with a new follow-up.

## Account states

What the client sees on `/account`, from the first visit to a refill.

### From assessment to delivery

The account shows the doctor's response, then tracks the order until the first follow-up.

```mermaid
flowchart TD
  new[No assessment yet] --> pending[With our doctor]
  pending -->|Doctor asks| needs_info[Doctor has a question]
  needs_info -->|Client replies| reply[With our doctor]
  pending -->|Care plan| plan_ready[Reviewed, products ready]
  plan_ready --> ordered[Order placed]
  ordered --> shipped[On its way]
  shipped --> upcoming[Follow-up soon]
  pending -->|Not Suitable| not_suitable[Doctor's advice]
  not_suitable -->|Concern| concern[With our doctor]
  classDef planned stroke-dasharray:5 4
  class needs_info,not_suitable,shipped,upcoming planned
```

### When contact is due

The account shows who needs to respond and whether the follow-up is complete or closed.

```mermaid
flowchart TD
  upcoming[Follow-up soon] --> contacting[Follow-up today]
  contacting -->|No reply| retrying[Waiting for your reply]
  retrying -->|No reply on third try| closed[Follow-up closed]
  retrying -->|Going Well| done[Follow-up done · Next steps]
  contacting -->|Going Well| done
  contacting -->|Needs Doctor| doctor[With your doctor]
  doctor -->|Going Well| done
  classDef planned stroke-dasharray:5 4
  class upcoming,contacting,retrying,closed,doctor,done planned
```

### After a completed follow-up

The next account state depends on whether the client wants more, prefers to wait, stops or needs a renewal.

```mermaid
flowchart TD
  done[Follow-up done] -->|Not Yet| upcoming[Follow-up soon]
  done -->|Order Refill| ordered[Order placed]
  done -->|Needs Renewal| renewal[Renew your prescription]
  renewal --> pending[With our doctor]
  done -->|Stopping| stopped[Stopped]
  classDef planned stroke-dasharray:5 4
  class done,upcoming,renewal,stopped planned
```

For Not Yet, the client picks the next contact date.

## States

| State | When | Client sees | Next step | Status |
| --- | --- | --- | --- | --- |
| No assessment yet | No answers sent | Your assessment | Start Free Assessment | Works |
| With our doctor | Answers sent | "You will hear from us within 24 hours." | Wait | Mockup, 60 seconds |
| Doctor has a question | Doctor chose Ask Client | The question, with a reply box | Reply | Planned |
| Reviewed | Doctor saved a care plan | The doctor's picks | Add to Cart | Mockup, sample rule |
| Doctor's advice | Doctor chose Not Suitable | The doctor's message | WhatsApp or clinic visit | Planned |
| Consultation offered | The doctor offers a free one after a check-in | The doctor's message | Pick a Time | Mockup, sample offer |
| Consultation booked | A time is chosen | Where, day and time | Request a Change | Mockup |
| Change requested | The client asked for another time or place | The current booking and the requested one | Wait for the clinic team | Mockup, 60 seconds |
| Consultation done | The time is over | The doctor's result | See Care Plan | Mockup |
| Consultation missed | The client did not attend | The missed time, and that it is still free | Book Again | Mockup, in the preview |
| Order placed | Checkout is complete | Your latest order | Wait for delivery | Mockup |
| On its way | The team marks it shipped | Courier and tracking | Wait for delivery | Planned |
| Follow-up soon | Delivered, contact not due yet | The date we will message | None | Planned |
| Follow-up today | Contact is due | We will message today | Start Check-in | Planned |
| Waiting for your reply | Attempt 2 or 3 | We tried to reach you | Start Check-in or WhatsApp | Planned |
| With your doctor | Needs Doctor, or a check-in with a problem | Your doctor will message | Wait | Planned |
| Follow-up done | Going Well | Thanks, and the refill action | Order Refill, or Start Check-in for Rx | Planned |
| Follow-up closed | No reply after 3 attempts | Message us any time | Start Check-in or WhatsApp | Planned |
| Stopped | The client chose Stopping | Message us to start again | WhatsApp | Planned |
| Renew your prescription | Doctor chose Needs Renewal | Your prescription needs a review | Renew Prescription | Planned |

## Improvements on Wireland

| Wireland | Here | Why |
| --- | --- | --- |
| Two journeys: a simple one, and a full one with Week 4, 12 and 24 check-ins | One journey, based on the simple one | Two versions of the same states drift apart |
| Client must pick a start date after delivery | Follow-ups count from the delivery date | One less step, and nobody gets stuck waiting for it |
| Checkout does not write orders to the account or the dashboard | One list of orders, read by both | The loop cannot start without it |
| Not Yet ends the follow-up | The client picks when to be asked again | A client who is still interested is not lost |
| Refills go through a product page | Order Refill puts the approved product in the cart | Fewer steps, and the approval is checked again at checkout |

## What changes from today

| Today | Planned |
| --- | --- |
| `/account` has no follow-up states yet | The overview shows each product with its follow-up: soon, today, waiting, done |
| An order never moves past "placed" | The clinic team marks it shipped, then delivered |
| The account ends at the order | Follow-up, check-in and refill keep going |
| Everyday products can be bought without an account | Still true. A guest is followed up on WhatsApp, and needs an account to check in |

## Files

| File | Role | Status |
| --- | --- | --- |
| `pages/site/account.php` | Assessment, doctor's picks and latest order | Works. Needs the product cards |
| `pages/site/data/account.php` | Account, assessment and order mockup | Works. Needs the new states |
| `pages/site/account-consultation.php` | Free consultation, at `/account/consultation` | Mockup |
| `pages/site/checkout-complete.php` | Order confirmation | Works |
| `pages/site/account-checkin.php` | Client check-in, at `/account/checkin` | Planned |
| `pages/site/account-renewal.php` | Prescription renewal, at `/account/renewal` | Planned |

## Rules

- Never show the client an internal note, an attempt count or the words "No Reply".
- One card per order, with every product in it, at `/account/orders`. The overview lists each product once, with its latest state.
- Each state has one clear next step. When there is nothing to do, say when the client will hear from the clinic.
- A client without an assessment is offered one, but can always buy everyday products without it.
