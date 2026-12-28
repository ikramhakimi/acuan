# Rx product: tasks

Planned on 28 December 2026. Phase 1 is done. The flow itself is described in [rx-product.md](rx-product.md).

Effort: **S** is one small change in one or two files. **M** touches several files or adds logic. **L** is new UI with
several states. Time is an estimate for Claude to write and check the mockup. It leaves out your review and the clinic's.

| Phase | Result | Effort | Time |
| --- | --- | --- | --- |
| 1. Modal | People learn why a doctor comes first, and see products without Rx | L | 3–4 min |
| 2. Product in the assessment | The doctor knows which product they asked about | M | 2 min |
| 3. Doctor's decision | The account shows recommended, another product or a talk | M | 2–3 min |
| 4. Buying | Only the recommended product can go in the cart | M | 2 min |
| 5. Check | Every state tested, with screenshots | M | 3–4 min |
| **Total** | | | **12–15 min** |

Phase 1 works by itself and can be shown first. Phases 2 to 4 depend on the one before.

## 1. Modal

- [x] **M** Modal with the product, reasons, steps and actions, in `rx-dialog.php`
- [x] **M** Open it from the card photo, name and button, and from the product page. Keep new-tab clicks and no-JavaScript links
- [x] **S** Up to 3 products without Rx, leaving out sold out products and those in the cart
- [x] **S** Close the modal before the cart drawer opens
- [x] **S** Continue Assessment when there are saved answers

Done when: all 12 Rx products open the modal with the right name, photo and price.

## 2. Product in the assessment

- [ ] **S** Pass the product to the assessment and keep it with the saved answers
- [ ] **S** Show the product during the questions and on the account step
- [ ] **S** Send it with sign up, Google, log in and confirm
- [ ] **S** Add the missing health answers: heart, blood pressure, liver, kidney, mood, prostate, medicines and allergies

Done when: the product survives a page reload and all four ways to send the answers.

## 3. Doctor's decision

- [ ] **M** Sample rule for recommended, another product and needs a talk
- [ ] **M** Show the decision in the account, with the next step
- [ ] **S** Show the state on cards, on the product page and in the modal

Done when: each state in the flow can be reached by answering the questions.

## 4. Buying

- [ ] **S** Allow the recommended Rx product in the cart, one pack at a time, and refuse the others on the server
- [ ] **S** Remove Rx products from the cart on Log Out
- [ ] **S** Ask for a log in at checkout when the cart has an Rx product

Done when: a form sent by hand for another Rx product is still refused.

## 5. Check

- [ ] **S** Walk through each path in the flow, from click to order
- [ ] **S** Keyboard, focus, Escape and screen reader names in the modal
- [ ] **S** Screenshots at 1440px and 390px. Needs a CSS and JS build from you if a new class or script is used
- [ ] **S** Update `rx-product.md`, `cart-drawer.md` and the table in `README.md`

## For the clinic, before launch

No time estimate: it depends on the clinic. None of these stops the mockup.

- [ ] Pharmacist confirms the legal status of each medicine, and whether it may be sold and shown online
- [ ] Doctor approves the modal copy, the health answers and the real decision rules
- [ ] Clinic decides on returns, discounts, how long a recommendation lasts and how many packs it covers

Left out on purpose, because a mockup does not need them: a real doctor's dashboard, reminder emails, identity checks,
refills and analytics.
