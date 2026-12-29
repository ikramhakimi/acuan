# Next task

- Task: TASK-015
- Title: Consultation booking
- Prepared: 30 December 2026, checked against the code at commit 2edc905, after TASK-073 and TASK-074

## Goal

A client whose doctor offers a free consultation picks the clinic or a video call, a day and a time, then sees it as booked,
done, or missed with a way to book again. A change of an existing booking waits for the clinic team's approval.

## Current behavior

- There is no consultation page, route or record. `/account/consultation` gives a 404 (the account routes are `src/routes.php:27-32`).
- `flows/assessment.md:55`, `:81` and `:133` let a doctor add a consultation to a care plan, with a booking button. The flow has no rule for
  price, place, times, changes or a second miss. The owner's rule is newer: free only after an assessment and a check-in.
- The check-in page does not exist. It is TASK-032. So the offer has to be a sample record.
- In Live, `demo_records()` shows every client the records of `account-sample.php` (`pages/site/data/account.php:41-51`). It has no consultation.
- `/account` puts an open question in a card at the top (`pages/site/account.php:89-107`), then What's Next (`:108-110`) from `account_events()`
  (`pages/site/data/account.php:198-220`).
- `log_out()` removes the client's records by name (`pages/site/data/account.php:101-122`).
- `pages/site/account-assessment.php:23-56` is the pattern for a form on an account page: same origin, errors, redirect, one notice.
- `preview_states()` gives every page starting with `site/account`, also the profile, the Client journey states
  (`pages/site/data/preview-states.php:108-132`). `number` is the assessment that a state opens on the page of one assessment.
- `preview_session()` builds the client of `using` only for the keys listed at `preview-states.php:176`, with the records of
  `preview_order_records()` (`:322`). Any other key becomes a new client with an assessment of their own (`:193-235`).
- `account` in a state is the state that account links open (`preview.php:101`). A state with `path` or `assessment` is for the checkout and the
  assessment pages, and `preview_session()` handles it first (`preview-states.php:138-146`). The consultation needs neither.
- `preview_url()` keeps the other query fields, except `sent`, `doctor` and `topic` on `/contact` and `/forgot-password` (`preview.php:43-46`).
- In a preview the switcher stops every POST form in the browser (`layouts/partials/site/preview-switcher.js`).
- `/policies/terms` already says that a consultation at the clinic is paid, and free only when the doctor offers it after an assessment and a
  check-in (`pages/site/data/policies.php:220-224`). `/policies/refund` asks clients to change or cancel an appointment at least 24 hours before
  (`:171-174`).
- Dr Rujhan works Monday to Friday (`pages/site/data/doctors.php:10`). The clinic is open 9:00 AM to 6:00 PM on those days
  (`pages/site/data/clinic.php:14`).
- The radio component is for five options or fewer (`components/radio/radio.docs.php`).

## Required change

### 1. Where the client starts

- The client starts on `/account`, from a card directly below the doctor's question. The card opens `/account/consultation`.
- The page has no item in the account menu. It uses `account_page()` with `account` as the current item, and a link Back to Overview.
- A guest goes to `/login`, as on the other account pages.

### 2. States

One function returns the state. Each state has one next step:

| State | When | Card on `/account` | Page | Next step |
| --- | --- | --- | --- | --- |
| `none` | No offer | No card | How a client gets a free consultation, and that a walk-in one is paid | Go to Your Account |
| `offered` | Offer without a time | "Your Doctor Offers a Free Consultation", Pick a Time | The doctor's message, why it is free, and the form | Book Consultation |
| `booked` | Time chosen, and not over | The day and time, See Booking | Clinic or video call, day, time, 30 minutes, doctor, free. The clinic address, or how the video link arrives | Request a Change |
| `changing` | A change waits for approval | The current day and time, and that a change is waiting, See Booking | The current booking, the requested one, and that the current one stays until our clinic team approves | Wait: "You will hear from us within one working day." |
| `done` | The time is over, or the result is done | "Your Consultation Is Done", See Result | The doctor's result message | See Care Plan, opens the assessment in the record |
| `missed` | The result is missed | "You Missed Your Consultation", Book Again | The time that was missed, that it is still free, and the form | Book Again |

- Order of the checks: no record, no time, result missed, result done, change waiting, time not over, else done. A consultation is over 30 minutes after it starts.
- Nobody plays the doctor, so in Live a booking becomes done by itself when it is over. Missed needs the result `missed` in the record or in the
  session booking. In the browser it is seen in the preview.
- Booked and changing add one event to What's Next, on the date of the current booking. The other states add none.
- Headings, buttons and status labels follow the copy rules in `AGENTS.md`. Show the state in words, not only in color.

### 3. Pick a time

- Three radio groups, all required: **Where**, At the Clinic or Video Call; **Day**, the next five working days of the doctor, starting tomorrow
  at the clinic; and **Time**: 10:00 AM, 11:30 AM, 2:30 PM, 4:00 PM. Every time is free on every day, for both. These are samples, and public
  holidays are ignored.
- The server checks that each value is in its list. Errors: "Choose the clinic or a video call.", "Choose a day." and "Choose a time."
- A first booking, and booking again after a missed one, need no approval. Saving redirects with 303 and shows "Your consultation is booked."
  once. Reload does not send the form again.
- A video call page says that our clinic team sends the link on WhatsApp before the call. There is no Join button, because there is no call.

### 4. Request a change

- **Request a Change** opens the same form at `?change=1`, with the current choices selected if they are still in the lists, the button
  Send Request, and a link Keep This Booking. The form says that our clinic team must approve the change. Where, day and time can all change.
- It works only while booked and before the start. Otherwise the page ignores `change`.
- Sending saves the request and shows "Your request is sent." once. The current booking stays valid until the approval. One request at a time.
- The same choices as now send no request, and the page shows the booking as it was.
- Nobody plays the clinic team, so in Live a request is approved after 60 seconds, like the pretend doctor (`REVIEW_SECONDS`). Then the page
  shows the new booking. A request that is not approved before the current booking starts has no effect.
- The form asks the client to send a change at least 24 hours before the appointment, the same as the policy page. It is advice: a later
  request is still accepted until the start, because our clinic team decides.
- Below Request a Change, one line: to cancel, message us on WhatsApp.
- A post without an offer, while a change waits, after it is done, or for a booking that has started saves nothing and opens the page again.

### 5. Data

- `account-sample.php` gets one `consultation`: number, doctor `rujhan`, check-in date, offer date, the doctor's message, `place` (''), `at` (null), `result`
  (''), the result message, and assessment `A-1042`. The message must suit a video call too. As with the other demo records, every client in Live sees this offer.
- A booking is in `$_SESSION['consultation']`: number of the offer, `place`, `at` (timestamp), `result` (''), and the waiting
  change, if any: `place`, `at` and when it was sent. It takes priority over the same fields of the
  record. Booking again replaces it. `log_out()` removes it and its notice.
- All dates use the clinic's time zone. Nothing is sent, paid or stored outside the session, and no text promises a reminder.

### 6. Preview states

Add these to Client journey, on every account page, after Refill Due and Prescription Expired:

| Key | Name | Description |
| --- | --- | --- |
| `consult-offer` | Consultation Offered | Free, no time chosen yet |
| `consult-booked` | Consultation Booked | At the clinic |
| `consult-video` | Video Call Booked | The link comes on WhatsApp |
| `consult-change` | Change Requested | Waiting for our clinic team |
| `consult-done` | Consultation Done | With the doctor's result |
| `consult-missed` | Consultation Missed | Can book again, still free |

- `/account/consultation` lists only Live, New Client ("No consultation offered yet"), these six, and `consult-errors`, With Errors,
  "Nothing chosen". Links to other account pages open `consult-offer` from With Errors: use the existing `account` field of a state.
- The client is the one of `using`, for all seven keys, so add them to the list at `preview-states.php:176`. Check-in and offer are after his delivery and before the consultation. The booked states are on the first sample day at
  10:00 AM. The change asks for the second sample day at 2:30 PM, and stays waiting. Done and missed were on the doctor's last working day before today, at 10:00 AM.
- On the page of one assessment, the six states open `A-1042`.
- `preview_url()` drops `change` on `/account/consultation`, in the same way as the fields of `/contact`, so no state opens with the change form by accident. Request a Change and Keep This Booking keep the state.

## Allowed files

- `src/routes.php` the route `/account/consultation`
- `pages/site/account-consultation.php` new, the page and its form
- `pages/site/data/consultation.php` new, state, sample times, saving
- `pages/site/data/account.php` load the new file, Log Out, the event
- `pages/site/data/account-sample.php` the offer
- `pages/site/account.php` the card
- `pages/site/data/preview-states.php` states and samples
- `pages/site/data/preview.php` drop `change` on this page

## Do not change

- The other cards, records, texts and links of the account pages, and all existing preview states.
- The care plan and advice pages. This task adds no booking button to them.
- The footer link Book a consultation, which opens the contact form (TASK-037), the Free Consultation panel on `/treatments`, the contact form
  and the policy pages.
- The check-in (TASK-032), and the clinic side: result form, approving or declining a change, Hand Over, Take Over.
- `components/`, `styles/`, `scripts/`, layouts. No new CSS, JavaScript or package. The form works without JavaScript.

## Acceptance criteria

1. In Live, a logged in client sees the offer on `/account`. Its button opens `/account/consultation`, with the doctor's message and why it is free.
2. The form shows five days, all Monday to Friday and none before tomorrow in Malaysia, four times, and a choice between the clinic and a video call.
3. Pressing Book Consultation books at once, without approval. The same day and time show on the page, the overview card and once in What's Next.
   The clinic choice shows the address. The video choice shows how the link arrives, and no address.
   Reload does not book again.
4. Sending without a place, a day or a time, or with a value that is not in the lists shows the error at that field and saves nothing.
5. Send Request keeps the current booking on the page, the card and in What's Next, and shows the requested one as waiting. Request a Change is
   gone. The form mentions the 24 hours. After 60 seconds and a refresh, the new booking shows everywhere, once. Keep This Booking and sending the same choices change nothing.
6. With the time set in the past, the page shows done and See Care Plan opens A-1042. With the result missed, it shows missed, and Book Again
   leads to booked. Before the start plus 30 minutes it is still booked, but Request a Change is gone once it starts. A request still waiting at the start has no effect.
7. A post while the state is none, changing or done, or after a booking has started, changes nothing. A post from another origin gets 403.
8. After Log Out and a new log in, the consultation is offered again, without a time. A guest who opens the page goes to `/login`.
9. Each state shows only its next step from part 2, and the state is clear without color.
10. Two clicks open each of the nine entries on `/account/consultation`, and each of the six new states on the other account pages. The account menu keeps
    the state. No preview sends a form, sets a cookie or changes the live booking.
11. In every preview, the check-in and offer dates come before the consultation, and done and missed are on a working day, whatever day today is.
12. No PHP warning on 7.4 and 8.x, no JavaScript error, and nothing overflows at 1440px and 390px. The switcher covers no control at the end of the page.

## Checks

- Developer: `php -l` on each changed PHP file. The code must run on PHP 7.4 and 8.x. No build.
- Master: criteria 1 to 12 on the local site. For 6, 7 and 11, a separate script outside the project sets the time and result. Screenshots of
  each state at 1440px and 390px, for faults only. If the compiled CSS lacks a class, ask the owner for a build.
- Code reviewer: the diff against this spec.
- Owner: the look, from links in the chat. No agent judges it.
- Master, after approval: add the rules to `flows/assessment.md` and `flows/client-journey.md`, the approval of a change to
  `flows/dashboard-operations.md`, the states to `PREVIEW-STATES.md`, and the answers
  below to `DECISIONS.md`.

## Questions

None. Answered by the owner on 30 December 2026:

1. Only a client whose doctor offers a free consultation books online. A paid one stays a walk-in or a contact message.
2. At the clinic or by video call.
3. Still free after a missed one, with no limit in the mockup.
4. Clients can ask for a change themselves. The operations team, "our clinic team" on the site, must approve it.
