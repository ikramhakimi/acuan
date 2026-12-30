# Assessment

Adapted on 28 December 2026 from the Wireland flow (`flow-assessment.md`), using its agreed model of one assessment per
client. The Wireland flow is the target, with the improvements listed below. Dashed steps in the diagrams are planned:
the client side works as a mockup, and the doctor side is not built here.

## Goal

A client answers once and gets a doctor's decision within 24 hours. A doctor always knows which cases are waiting, who owns
each one and what the client still needs to answer.

## Entry points

- Client: Start Free Assessment, across the site, the empty cart and an Rx product. See [Rx product](rx-product.md).
- Client, later: a renewal from the account, at `/account/renewal`. A Concern check-in is planned. See [Follow-ups](follow-ups.md).
- Doctor: the Assessments queue in the dashboard, at `/dashboard/assessments`. **Placeholder**

## Flow

### From answers to review

A doctor claims the case and can ask a question, record a care plan, give advice or release the case.

```mermaid
flowchart TD
  quiz[Client answers 10 questions] --> register[Sign up, Google or log in]
  register --> new[New · Open]
  new -->|Doctor claims| in_review[In Review · Mine]
  in_review -->|Release| released[New · Open]
  in_review -->|Ask Client| awaiting[Awaiting Client]
  in_review -->|Record Care Plan| reviewed[Reviewed]
  in_review -->|Not Suitable| not_suitable[Doctor's advice]
  classDef planned stroke-dasharray:5 4
  class in_review,awaiting,not_suitable planned
```

### Waiting for a reply

A reply goes to the doctor who owns the case or back to Open if the doctor has released it.

```mermaid
flowchart TD
  awaiting[Awaiting Client] -->|Client replies| in_review[In Review · Mine]
  awaiting -->|Release| awaiting_open[Awaiting Client · Open]
  awaiting_open -->|Doctor claims| claimed[Awaiting Client · Mine]
  awaiting_open -->|Client replies| new[New · Open]
  awaiting -->|No reply by day 14| closed[Closed, easy to restart]
  closed -->|Client restarts| restart[New · Open]
  classDef planned stroke-dasharray:5 4
  class awaiting,in_review,awaiting_open,claimed,closed planned
```

### Care plan and consultation

A plan can include any combination of recommended products, a prescription and a consultation.

```mermaid
flowchart TD
  reviewed[Reviewed] -->|Consultation| consult[Pending Consult · Mine]
  consult -->|Not Suitable| not_suitable[Doctor's advice]
  consult -->|Plan Confirmed| consult_done[Consultation done · Reviewed]
  consult -->|Did Not Attend| rebook[Pending Consult · Rebook]
  reviewed -->|Products| picks[Doctor's picks in account]
  reviewed -->|Prescription| rx[Rx product unlocked]
  consult_done --> order[Client orders]
  picks --> order
  rx --> order
  order --> follow_ups[Follow-ups]
  classDef planned stroke-dasharray:5 4
  class consult,consult_done,not_suitable,rebook,rx,follow_ups planned
```

### How the case is handled

1. **The answers enter Open.** They have no doctor yet. An Rx product the client asked about travels with them (**Exists**).
2. **A doctor claims the case.** It moves to that doctor's Mine. The first claim wins, and a second doctor is told who has
   it. The doctor can release a case that has no decision yet.
3. **The doctor decides.** One of three:
   - **Ask Client**: one question per round, with an optional photo request. The case comes back when the client replies.
     The client gets a reminder on day 3. The case closes on day 14, with an easy way to restart.
   - **Record Care Plan**: any mix of prescription, recommended products and consultation, with a message for the client.
   - **Not Suitable**: a reason for the clinic, and a message for the client, who is pointed to WhatsApp or a clinic visit.
4. **A consultation ends with a result**: Plan Confirmed, Not Suitable or Did Not Attend. After Did Not Attend it stays in
   Pending Consult, to be booked again. The plan's doctor can hand it over at any time. After 3 days without a result, any doctor can take it over.
5. **The client sees the result on `/account`.** After an order, [Follow-ups](follow-ups.md) take over.

### Booking a consultation

- A doctor offers a free consultation only after an assessment and a check-in. A walk-in consultation is paid, and is not booked online.
- The client picks the clinic or a video call, a day and a time at `/account/consultation`. It is 30 minutes. The first booking needs no approval.
- The client can request a change until it starts. The current booking stays valid until the clinic team approves the change. A request that is
  not approved before the start has no effect. We ask for at least 24 hours, as the refund policy does.
- After a missed one the client books again. It is still free.

## Coming back to the doctor

A client has one assessment. Later check-ins reopen it as a new round, instead of starting a second case.

```mermaid
flowchart TD
  first[First assessment] --> open[New · Open]
  open -->|Doctor claims| round[In Review]
  round -->|Record Care Plan| plan[Reviewed · Plan 1, 2, 3]
  round -->|Not Suitable| advice[Doctor's advice]
  plan --> checkin{Client checks in}
  checkin -->|Progress going well| same_plan[Keep the current plan]
  checkin -->|Concern or renewal| reopened[New round · Open]
  advice -->|Client returns| reopened
  reopened -->|Any doctor claims| next_review[In Review]
  classDef planned stroke-dasharray:5 4
  class round,advice,checkin,reopened,next_review planned
```

- Each round has a reason: New Client, Concern, Renewal or Returning. Only Renewal is built, as a mockup in `pages/site/data/renewal.php`.
- Each care plan has a version. The client sees the latest one only. Doctors see all of them.
- A check-in sent while the assessment is open joins the current round.
- The card shows which doctor decided last time, but any doctor can claim it.

## Improvements on Wireland

Wireland agreed most of these, but its demo does not have them yet. Here they are part of the flow from the start.

| Gap in Wireland | Improvement | Done when |
| --- | --- | --- |
| A case that waits for the client never ends | Reminder on day 3, close on day 14 | It leaves Mine, and the client sees how to restart |
| A consultation depends on one doctor | Hand Over, and Take Over after 3 days | Another doctor can record the result |
| A consultation can only end with a plan | Plan Confirmed, Not Suitable or Did Not Attend | Every result closes or rebooks the case |
| A saved decision cannot be corrected | Amend Plan saves the next version, and keeps the earlier one in the history | The client sees only the corrected plan |
| Replies are sorted by the date of the assessment | Sort and age them by the date of the reply | A reply from today says Today |
| Not Suitable has no reason | The doctor picks a reason that only staff see | The reason shows on the case |
| Renewal asks everything again | Reuse the last check-in when it is under 14 days old, and ask only the health questions | A renewal takes one step |
| The site's assessment is not connected to the queue | The answers people send here enter Open | The 60-second sample rule can go |

## States

| Status | Owner | Queue view | Client sees | Next | On this site |
| --- | --- | --- | --- | --- | --- |
| New | Any doctor | Open | With our doctor | Claim | Mockup, `pending` |
| In Review | The doctor who claimed it | Mine | With our doctor | Ask, decide or release | Planned |
| Awaiting Client | Client | Mine, or Open after a release | Doctor has a question | Reply | Planned |
| Reviewed, consultation pending | The plan's doctor | Mine, Pending Consult | A free consultation to book, on `/account` | Record the outcome | Client side is a mockup |
| Reviewed | None | Reviewed, last 14 days | Doctor's picks | Order | Mockup, `reviewed` |
| Closed, no reply | None | Reviewed, last 14 days | Assessment closed, with a restart button | Restart | Planned |
| Not Suitable | None | Reviewed, last 14 days | Doctor's advice | WhatsApp or clinic visit | Planned |

## How it matches the Rx flow

[Rx product](rx-product.md) names the decision from the client's side. This table keeps both flows on the same words.

| Doctor's action | Rx state on the site |
| --- | --- |
| Record Care Plan, with the product they asked about | Recommended |
| Record Care Plan, with another Rx product | Another product fits better |
| Record Care Plan with a consultation, Ask Client or Not Suitable | Needs a talk first |

## Mockup

- No doctor reads the answers. The review ends after 60 seconds: `REVIEW_SECONDS` in `pages/site/data/account.php`.
- The decision follows a sample rule. With an Rx product it depends on the answers, see [Rx product](rx-product.md). The queue, claiming and the doctor's side of a consultation are not built here.
- Every client sees one sample consultation offer. A change is approved after 60 seconds, and a booking is done 30 minutes after it starts.
  A missed one shows only in the preview.
- Try the doctor side in the Wireland demo until the dashboard pages exist in this project.

## Files

| File | Role | Status |
| --- | --- | --- |
| `pages/site/assessment-quiz.php`, `assessment-quiz-register.php`, `assessment-quiz-complete.php` | Questions, account and confirmation | Works |
| `pages/site/data/assessment.php` | The 10 questions | Works |
| `pages/site/data/account.php` | Saves the answers with the Rx product they are about, and gives the sample decision | Works. Needs rounds and statuses |
| `pages/site/account-consultation.php`, `pages/site/data/consultation.php` | Booking a consultation, its states and sample times | Mockup |
| `pages/dashboard/assessments.php` | The queue: Mine, Open, All Active and Reviewed | Planned |
| `pages/dashboard/assessment.php` | One case: answers, photos, history and the decision | Planned |

## Rules

- Only the doctor who claimed a case can ask, decide, add notes or release it.
- A care plan needs a message and at least one part: prescription, products or consultation.
- A prescription has a dosage, 1 to 180 days per order, 1 to 12 orders, and is valid for 3, 6 or 12 months.
- A new prescription replaces an earlier one for the same product.
- Any doctor can stop a prescription, with a reason the client sees.
- Internal notes are never shown to the client.

## Open questions

- Confirm the 3-day reminder, the 14-day close and the 3-day takeover with this clinic. They were agreed for Wireland.
- Confirm the Not Suitable reasons with the doctors: Needs In-Person Exam, Medical Condition, Outside Scope or Other.
