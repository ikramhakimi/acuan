# Client side: tasks

Checked on 29 December 2026 by reading the code and sending the forms on the local site. Covers what a client sees in
[Client journey](client-journey.md) and [Assessment](assessment.md). The doctor and clinic dashboards are not counted.

Effort: **S** is one small change (1 point). **M** touches several files or adds logic (2 points). **L** is new UI with
several states (4 points). Progress is the points of ticked tasks divided by all points, in this file and in
[Rx product tasks](rx-product-tasks.md), which holds the Rx part. Pictures and copy are not counted.

## Progress

| Part | Points done | Progress |
| --- | --- | --- |
| Built so far | 25 of 25 | 100% |
| 1. Fix the assessment and log in | 0 of 6 | 0% |
| 2. Records behind the account | 0 of 7 | 0% |
| 3. Account pages | 0 of 14 | 0% |
| Rx product, in its own file | 7 of 23 | 30% |
| 4. After delivery | 0 of 13 | 0% |
| 5. Supporting pages | 0 of 4 | 0% |
| 6. Check | 0 of 4 | 0% |
| **Client side** | **32 of 96** | **33%** |

Another view, by what a client can reach today:

| Flow | Client states that show | Progress |
| --- | --- | --- |
| Client journey | 4 of 15: no assessment, with our doctor, reviewed, order placed | 27% |
| Assessment | 3 of 7: new, in review (looks the same to the client), reviewed | 43% |

## Built so far

- [x] **L** Shop and product pages
- [x] **M** Treatment, doctor and contact pages that lead to the assessment
- [x] **L** Assessment with 10 questions, saved in the browser
- [x] **M** Account step of the assessment: sign up, or confirm when logged in
- [x] **S** Assessment sent page
- [x] **L** Cart drawer and cart page
- [x] **L** Checkout, payment and confirmation
- [x] **M** Log in, register and log out
- [x] **M** Account with the assessment, the doctor's picks and the latest order

## 1. Fix the assessment and log in

- [ ] **S** Send the answers with Google and Apple on `/login` and `/register`. **Bug:** with `?from=assessment` the answers
  are not sent, and the client lands back on the questions
- [ ] **S** Refuse an assessment without answers. Today `/assessment-quiz-register` can be opened directly and sent empty
- [ ] **S** Ask before a second assessment. Today it replaces the first one without a word, even when it is reviewed
- [ ] **S** Link to the account from the assessment sent page and the order confirmation. A guest gets Create Account
- [ ] **S** Ask for a name and phone number on `/register`. Today the name is guessed from the email, and the clinic has no
  number to message
- [ ] **S** Forgot password page, with its "check your email" state

Done when: all ways to log in or sign up end on the assessment sent page, with the answers saved.

## 2. Records behind the account

- [ ] **M** Keep a list of orders, each Placed, Shipped or Delivered, with dates. Today a new order replaces the last one
- [ ] **M** One place that works out the state of each product a client ordered, from the States table of the journey
- [ ] **M** Demo controls on the account, to play the doctor and the clinic team and open any state. They replace waiting
  60 seconds, and stand in for the dashboard
- [ ] **S** Bring a client's records back when they log in again. Today Log Out deletes the assessment and orders

Done when: every state in the journey can be opened in two clicks, without the dashboard.

## 3. Account pages

- [ ] **L** Account home: one card per product with the tracker Ordered, Delivery, Follow-up, Refill, and one next step
- [ ] **M** Order history and order details, with courier and tracking
- [ ] **M** Assessment result: care plan with the doctor's message, Doctor's advice, and Closed with a restart button
- [ ] **M** Doctor has a question: the question, a reply box and an optional photo
- [ ] **M** Consultation: pick a time, then booked, done, or missed and book again
- [ ] **M** Profile: name, phone number, address and password. Checkout fills in the saved address

Done when: each state shows one clear next step, or says when the client will hear from the clinic.

## 4. After delivery

- [ ] **M** Follow-up states on the product card: soon, today, waiting for your reply, with your doctor, done, closed, stopped
- [ ] **L** Check-in at `/account/checkin`: Progress and Concern, at least 2 photos, and the result for each answer
- [ ] **M** Renewal at `/account/renewal`, asking only the health questions after a recent check-in
- [ ] **M** Next supply: Order Refill, Not Yet with a date, or Stopping
- [ ] **M** Rx refill: the account, cart and checkout all check the same approval. Needs phase 4 of the Rx tasks
- [ ] **S** Concern and renewal reopen the one assessment as a new round

Done when: a client can go from delivery to a second order, for an everyday and an Rx product.

## 5. Supporting pages

- [ ] **S** Point Book a consultation in the footer to the contact form with its topic chosen. Today it goes nowhere
- [ ] **S** Give Results and case studies in the footer a page, or remove it. Today it goes nowhere
- [ ] **M** Privacy, shipping, refund and terms pages from one template, linked in the footer and on `/register`

Done when: no link on the client side goes to `#`.

## 6. Check

- [ ] **M** Click through every state and every arrow of both flows, with and without an account
- [ ] **S** Screenshots at 1440px and 390px, keyboard and focus
- [ ] **S** Update the two flows, `follow-ups.md`, `FLOW_LINKS` in `pages/site/data/flows.php` and the README table

## Order and time

Time is an estimate for Claude to write and check the mockup. It leaves out your review.

| Step | Work | Points left | Time | Why here |
| --- | --- | --- | --- | --- |
| 1 | Fix the assessment and log in | 6 | 3–4 min | Stands alone, and one of them is a bug |
| 2 | Records behind the account | 7 | 4–5 min | Every page after this reads them |
| 3 | Account pages | 14 | 8–10 min | The biggest gap a client can see |
| 4 | Rx product, phases 2 to 5 | 16 | 9–11 min | Needs the assessment result in the account |
| 5 | After delivery | 13 | 7–9 min | Needs orders, cards and the Rx rule |
| 6 | Supporting pages | 4 | 2–3 min | Can move to any point |
| 7 | Check | 4 | 4–5 min | Last |
| | **Total** | **64** | **37–47 min** | |

Steps 1 to 3 give an account page that can be shown to the clinic.

## Not in the flows yet

Profile, order history and forgot password are in the tasks above, but the two flows do not mention them. Other gaps,
not counted until someone decides:

- Previews of the messages a client gets: order confirmed, doctor replied, order shipped, follow-up due.
- Cancelling an order, or asking for the 14-day return.
- What happens to the client when a payment fails. The mockup payment always works.

## Copy notes

Not counted in the progress.

- "You will hear from us within 24 hours" does not say how. Name the channel: WhatsApp, email or the account.
- The account step says "Assessment complete" at 100%, but the answers are not sent yet. "Last step" is clearer.
- "Our doctor picked these products for you" gives no doctor's name and no reason. The care plan message should.
- `/register` says "you agree to our Privacy Policy" without a link to it.
