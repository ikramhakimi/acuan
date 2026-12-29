# Dashboard operations

Adapted on 28 December 2026 from the Wireland flow (`flow-dashboard-operations.md`), which is the target, with the
improvements listed below. Dashed steps in the diagrams are planned.
This project has the storefront. The dashboard pages below are not built here yet.

## Goal

The clinic team can follow one product from sale to refill, and see at each step who has to act: the team, a doctor or
the client.

## Entry points

- A new order from the storefront checkout.
- A new assessment from the site. See [Assessment](assessment.md).
- The daily queue: follow-ups that are due today or overdue. See [Follow-ups](follow-ups.md).

## Flow

### Products, assessment and delivery

An everyday product goes straight to an order, while an Rx product needs an assessment and a prescription first.

```mermaid
flowchart TD
  rx_product[Rx product] -->|Doctor first| new_assessment[New assessment]
  new_assessment --> care_plan[Care plan and prescription]
  care_plan --> order[Order placed]
  basic[Everyday product] --> order
  order --> shipped[Shipped]
  shipped --> delivered[Delivered]
  delivered --> ops[Clinic team follow-up]
  classDef planned stroke-dasharray:5 4
  class care_plan,shipped,delivered,ops planned
```

Contact is due after the product's interval, or 23 days after delivery by default.

### Clinic and doctor follow-ups

The team can offer an assessment for an everyday product with little progress or pass a problem to a doctor.

```mermaid
flowchart TD
  ops[Clinic team follow-up] -->|Little progress| new_assessment[Offer a new assessment]
  ops -->|Needs Doctor| doctor_fu[Doctor follow-up]
  ops -->|Going Well| closed[Going Well · Next supply]
  ops -->|No reply| missed[Team retries or closes]
  doctor_fu -->|Review Again| again[Next doctor follow-up]
  doctor_fu -->|Going Well| closed
  doctor_fu -->|No reply| missed_doctor[Doctor retries or closes]
  classDef planned stroke-dasharray:5 4
  class ops,doctor_fu,closed,missed,again,missed_doctor planned
```

For Review Again, the doctor schedules the next review in 7, 14 or 30 days.

### No reply

Each team retries after three days and ends the follow-up on its third unanswered attempt.

```mermaid
flowchart TD
  missed{Clinic team attempts} -->|First or second| ops[Clinic team follow-up]
  missed -->|Third| ended[Follow-up ends without refill]
  missed_doctor{Doctor attempts} -->|Third| ended
  missed_doctor -->|First or second| doctor_fu[Doctor follow-up]
  classDef planned stroke-dasharray:5 4
  class missed,ops,ended,missed_doctor,doctor_fu planned
```

### Refill and renewal

A client who is doing well can reorder, set a later contact date or stop.

```mermaid
flowchart TD
  closed[Going Well · Next supply] -->|Not Yet| ops[Contact on the chosen date]
  closed -->|Rx check-in| refill_request[Refill request · Needs Approval]
  refill_request -->|Needs Renewal| renewal[Renewal round]
  renewal --> care_plan[Care plan and prescription]
  refill_request -->|Approve Refill| order[Order placed]
  closed -->|Everyday product| order
  closed -->|Stopping| ended[Follow-up ends without refill]
  classDef planned stroke-dasharray:5 4
  class closed,ops,refill_request,renewal,care_plan,ended planned
```

An order starts the loop, and a doctor joins when the product needs a prescription, the
prescription no longer covers a refill, or an everyday product is not working.

## Stages

| Stage | Dashboard page | What staff do | Hands over to | Status |
| --- | --- | --- | --- | --- |
| Product | `/dashboard/products` | Set everyday or Rx, stock and the follow-up interval | Order | Planned. Products are in a data file |
| Assessment | `/dashboard/assessments` | Claim, ask, record a care plan | Order | Planned. The client side works |
| Consultation change | Not decided | Clinic team approves or declines a change the client asked for | Doctor, at the new time | Planned. The client side is a mockup |
| Order | `/dashboard/orders` | Pack, mark shipped, mark delivered | Follow-up | Planned. Checkout works as a mockup |
| Follow-up, clinic team | `/dashboard/follow-ups` | Message the client and record the outcome | Doctor, refill or close | Planned |
| Follow-up, doctor | `/dashboard/follow-ups` | Review problems and approve refills | Order or renewal | Planned |

## Handovers

| From | To | What triggers it | Rule |
| --- | --- | --- | --- |
| Product | Order | Client buys | Everyday: any time. Rx: only the recommended product |
| Order | Follow-up | Staff mark it delivered | One follow-up per product, due after its interval |
| Clinic team | Doctor | Needs Doctor, or a check-in with a problem | Due today, with the team's note |
| Follow-up | Order | Going Well, and the client wants more | Everyday products only |
| Client | Clinic team | Request a Change on a booked consultation | The current booking stays until the team approves. Answer within one working day |
| Check-in | Refill request | Client wants an Rx refill | A doctor must approve it |
| Refill request | Order | Approve Refill | Reserves one order of the prescription, and the paid order uses it |
| Refill request | Assessment | Needs Renewal | Reopens the client's one assessment |

## Improvements on Wireland

| Gap in Wireland | Improvement |
| --- | --- |
| Checkout does not write orders. A demo button stands in for refills | Checkout writes every order, first or refill |
| The flow begins at Rx product with a care plan | It begins with the assessment, which is where the client really starts |
| A team filter changes what is shown, not what is allowed | Each action checks the person's role: a doctor decision needs a doctor |
| Each queue shows its own work | A Today page lists what is overdue or due in all queues |

## States

| Order state | Set by | Client sees | Status |
| --- | --- | --- | --- |
| Placed | Checkout | Order confirmed, and the order in the account | Mockup |
| Shipped | Clinic team | On its way, with courier and tracking | Planned |
| Delivered | Clinic team | Follow-up soon | Planned |

## Connecting the site and the dashboard

What has to change for both sides to use the same records, in this order.

1. The storefront keeps a list of orders, not only the latest one, and each product line keeps its ID and quantity.
2. The orders page reads that list and can mark an order shipped and delivered.
3. Delivery creates the follow-ups.
4. The assessment queue reads the answers that the site already saves, and its decision replaces the 60-second sample rule.
5. The account reads all of them.

## Files

| File | Role | Status |
| --- | --- | --- |
| `pages/site/data/clinic-products.php` | Products. `prescription` marks an Rx product | Works. Needs a follow-up interval |
| `pages/site/data/account.php` | `place_order()` saves the order | Works. Keeps one order only |
| `pages/dashboard/index.php`, `layouts/dashboard.php` | The dashboard shell, with example content | Works |
| `pages/dashboard/orders.php`, `follow-ups.php`, `assessments.php`, `products.php`, `client.php` | The pages above, and one client across all of them | Planned |

## Rules

- Every row that names a client, an order or an assessment links to it.
- Each record has one owner at a time: the clinic team, one doctor or the client.
- The server checks the Rx rule on every order, including a refill.
- Staff never type a client's decision for them. A client's check-in and a staff outcome are marked differently.
