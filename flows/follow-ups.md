# Follow-ups

Adapted on 28 December 2026 from the Wireland flow (`flow-follow-ups.md`). Nothing here is built in this project yet, except
the parts marked **Exists**. The Wireland flow is the target, with the improvements listed below. Dashed steps in the
diagrams are planned.

## Goal

Every delivered product gets one timely check on how it is going. Problems reach a doctor the same day, and a client who is
doing well can order the next supply before the current one runs out.

## Entry points

- An order is marked delivered in the dashboard. See [Dashboard operations](dashboard-operations.md).
- A client starts a check-in from the account.
- Staff open the Follow-ups queue, at `/dashboard/follow-ups`.

## Flow

### First contact and doctor review

The clinic team contacts the client when the product interval ends and sends any problem to a doctor with a note.

```mermaid
flowchart TD
  delivered[Order delivered] --> ops[Clinic team follow-up]
  ops -->|Contact due| checkin[Client can check in]
  ops -->|Needs Doctor| doctor_review[Doctor review · due today]
  ops -->|Going Well| going_well[Next supply options]
  ops -->|No reply| missed[Team retries or closes]
  doctor_review -->|Review Again| again[Doctor reviews again]
  doctor_review -->|Going Well| going_well
  doctor_review -->|No reply| missed_doctor[Doctor retries or closes]
  classDef planned stroke-dasharray:5 4
  class delivered,ops,checkin,doctor_review,going_well,missed,again,missed_doctor planned
```

### No reply

The clinic team and the doctor each have up to three attempts, three days apart.

```mermaid
flowchart TD
  missed{No reply to clinic team} -->|First or second| ops[Retry clinic follow-up]
  missed -->|Third| chain_ended[Follow-up closed, no reply]
  missed_doctor{No reply to doctor} -->|Third| chain_ended
  missed_doctor -->|First or second| doctor_review[Retry doctor review]
  chain_ended -->|Client returns| checkin[Client check-in]
  classDef planned stroke-dasharray:5 4
  class missed,ops,chain_ended,missed_doctor,doctor_review,checkin planned
```

### The next supply

When things are going well, the client can order more, choose a later contact date or stop.

```mermaid
flowchart TD
  going_well{Next supply?} -->|Not Yet| ops[Contact on the chosen date]
  going_well -->|Everyday product| refill_order[Refill order]
  refill_order -->|Delivered| delivered[New follow-up starts]
  going_well -->|Rx product| checkin[Client check-in]
  going_well -->|Stopping| stopped[Stopped]
  classDef planned stroke-dasharray:5 4
  class going_well,ops,refill_order,delivered,checkin,stopped planned
```

### Rx refill and renewal

A doctor can keep the request open for another review, approve one order or record a note and send a renewal link.

```mermaid
flowchart TD
  needs_approval[Doctor · Needs Approval] -->|Review Again| again[Request stays open for review]
  needs_approval -->|Approve Refill| approved[Refill approved]
  approved -->|Valid prescription| refill_order[Refill order]
  approved -->|Prescription invalid| renewal_link[Send Renewal Link]
  needs_approval -->|Needs Renewal| renewal_link
  renewal_link --> renewal[Renewal check-in]
  renewal --> assessments[Reopen or join the assessment]
  classDef planned stroke-dasharray:5 4
  class needs_approval,again,approved,refill_order,renewal_link,renewal,assessments planned
```

### Contact and record keeping

1. **Delivery opens a follow-up**, one for each product in the order, whatever the quantity.
2. **The clinic team contacts the client on WhatsApp** with a message that is already written, then records the outcome by
   hand. The dashboard cannot tell whether the message was sent.
3. **Each outcome closes the record.** It opens the next one when more work is needed, so the history stays readable.
4. **The client can check in without waiting**, once per follow-up, with at least 2 photos.
5. **A doctor decides** on problems and on Rx refills. An approval reserves one order of the prescription.

## Check-in routing

### Choosing a check-in

Use Progress when contact is due, the client wants an Rx refill or the last follow-up closed without a reply.

```mermaid
flowchart TD
  start[Client opens the account] --> type{Which check-in?}
  type -->|Follow-up or refill| progress[Progress]
  type -->|Something is wrong| concern[Concern]
  type -->|Doctor requests renewal| renewal[Renewal]
  concern --> is_open{Assessment open?}
  renewal --> is_open
  is_open -->|No| reopen[Reopen as a new round]
  is_open -->|Yes| join[Join the current round]
  classDef planned stroke-dasharray:5 4
  class type,progress,concern,renewal,is_open,reopen,join planned
```

### Progress check-in

A problem goes to a doctor today, even if the client also wants a refill.

```mermaid
flowchart TD
  progress[Client check-in · Progress] --> answer{Stopped, worse or side effects?}
  answer -->|Yes| doctor_review[Doctor review · due today]
  answer -->|No| wants{Rx refill?}
  wants -->|Yes| needs_approval[Doctor · Needs Approval]
  wants -->|No| going_well[Going Well, closed]
  going_well -->|Little progress| suggest[Offer a free assessment for an everyday product]
  doctor_review --> decide[Doctor decides in Follow-ups or on the assessment]
  needs_approval --> decide
  classDef planned stroke-dasharray:5 4
  class progress,answer,doctor_review,wants,needs_approval,going_well,suggest,decide planned
```

## Outcomes

| Who and what | Result |
| --- | --- |
| Clinic team or doctor: **Going Well** | Closes the follow-up, with Wants Refill, Not Yet or Stopping. Not Yet needs a date, and opens the next contact on it |
| Clinic team: **Needs Doctor** | Needs an internal note. Opens a doctor record due today |
| Doctor: **Review Again** | Needs a note, and 7, 14 or 30 days. A refill request stays open |
| Clinic team or doctor: **No Reply** | Tries again in 3 days. The third one closes the follow-up |
| Doctor: **Approve Refill** | Needs a prescription that is in date, not stopped and has orders left |
| Doctor: **Needs Renewal** | Only when the refill cannot be approved. Sends the client a renewal link |

## Improvements on Wireland

| Gap in Wireland | Improvement | Done when |
| --- | --- | --- |
| Order Refill shows without checking the approval | The account, the cart and checkout read the same approval, for this client and product | A refill without a valid approval is refused |
| A check-in with a problem loses the refill request | Keep the request beside the review. The doctor approves it, delays it or asks for a renewal | The request is still there after the review |
| An approval counts as used at once, even if nobody orders | It reserves one order. The paid order uses it, and a cancelled approval gives it back | One paid order counts once |
| An approval nobody used leaves Completed after 14 days | Keep it in Action Needed until it is ordered or cancelled | It can still be found on day 15 |
| An approval blocked at the order has no way forward | Send Renewal Link from the approval | The client can renew without a new check-in |
| Not Yet can still offer an order at once | Ask for a date, and contact the client again on it | The next contact shows in Upcoming |
| Nobody knows if a WhatsApp message was sent | Staff tick Message Sent, separate from the outcome | A second person does not message again |
| Staff cannot see that a client was offered an assessment | Show it on the follow-up | The team can mention it on WhatsApp |
| Two follow-ups can each start a renewal | A second renewal joins the open round | The client has one open renewal |

## States

| State | Queue view | Shown to the client as |
| --- | --- | --- |
| Not due yet | Upcoming | Follow-up soon |
| Due today | Action Needed | Follow-up today |
| Overdue | Action Needed, at the top | Follow-up today |
| Attempt 2 or 3 | Action Needed or Upcoming | Waiting for your reply |
| With a doctor | Doctors | With your doctor |
| Needs Approval | Doctors | With your doctor |
| Refill approved | Action Needed until it is ordered | Follow-up done, with Order Refill |
| Going Well | Completed, last 14 days | Follow-up done |
| Closed, no reply | Completed, last 14 days | Follow-up closed |
| Stopped | Completed, last 14 days | Stopped |
| Needs Renewal | Completed, last 14 days | Renew your prescription |

The client side of these states is a mockup on `/account`, in `pages/site/data/product-state.php`. A check-in opens
`/account/checkin`, and every one can be read again on `/account/assessments`. A renewal starts on the prescriptions page and opens `/account/renewal`. The queue is still planned.

## Files

| File | Role | Status |
| --- | --- | --- |
| `pages/site/data/account.php` | Holds the order that a follow-up starts from | **Exists**. Has no delivery date |
| `pages/site/data/follow-ups.php` | Records, rules and sample clients | Planned |
| `pages/dashboard/follow-ups.php` | The queue and the form that records an outcome | Planned |
| `pages/site/account-checkin.php` | Progress and Concern check-ins | Mockup. The rules are in `pages/site/data/check-in.php` |
| `pages/site/data/refill.php` | Who can order a prescription product, and what comes first | Mockup. The sample doctor answers after 60 seconds |
| `pages/site/account-renewal.php` | Renewal check-in | Mockup. The rules are in `pages/site/data/renewal.php` |

## Rules

- The first contact is 23 days after delivery, a week before a 30-day supply ends. A product can have its own interval.
- Three attempts per team, 3 days apart.
- One record is one contact attempt. Records of the same order and product form one chain.
- A doctor's summary is shown to the client. An internal note never is.
- One approval covers one order of one pack. The first pack of a new or renewed prescription needs none (**Exists**).
- A problem after an approval puts it on hold, also when the pack is in the cart. The client asks again in a new check-in (**Exists**).
- Check the prescription again when the refill order is placed, not only when it is approved.
- A refill of an Rx product goes through the same cart rule as the first order. See [Rx product](rx-product.md).

## Open questions

- Confirm the follow-up interval for each product. Kits, serums and shampoo do not all last 30 days.
- Decide how long an approval stays open before it is cancelled. In the mockup it has no end date.
