# Flows

How people move through the RR HairClinic site: one Markdown file per flow, kept beside the code it describes.
This folder is for project flows only. Component documentation lives in `/docs`.

The same files are shown as pages at `/flows`, with the diagrams drawn. The pages read these files, so there is no second
copy to update.

## How the flows connect

Everyday products go straight to the cart, while an Rx product or a request for advice starts with an assessment.

```mermaid
flowchart TD
  shop[Shop and treatments] -->|Rx product| rx_product[Rx product]
  rx_product -->|Doctor first| assessment[Assessment]
  shop -->|Not sure| assessment
  assessment -->|Care plan| cart_drawer[Cart drawer]
  shop -->|Everyday product| cart_drawer
  cart_drawer -->|Order delivered| follow_ups[Follow-ups]
  follow_ups -->|Refill| refill_cart[Cart drawer for a refill]
  follow_ups -->|Concern or renewal| next_assessment[Return to assessment]
  classDef planned stroke-dasharray:5 4
  class follow_ups planned
```

[Client journey](client-journey.md) shows the same loop from the client's side, and
[Dashboard operations](dashboard-operations.md) from the clinic's side.

## All flows

| Flow | What it covers | Status |
| --- | --- | --- |
| [Client journey](client-journey.md) | The whole loop for a client: choose, order, delivery, follow-up, refill, and what the account shows | First part works, the rest planned |
| [Client side tasks](client-journey-tasks.md) | Pointer to the task list, `docs/management/TASKS.md` | Moved |
| [Assessment](assessment.md) | From 10 questions to a doctor's decision, and how a client comes back to the doctor | Client side works, doctor side planned |
| [Follow-ups](follow-ups.md) | Contact after delivery, check-ins, doctor reviews, refill approval and renewal | Planned |
| [Dashboard operations](dashboard-operations.md) | How products, orders, follow-ups and assessments hand work to each other | Planned |
| [Cart drawer](cart-drawer.md) | Empty cart, shop, adding and changing products, sets, assessment, checkout | Complete as a mockup |
| [Cart drawer tasks](cart-drawer-tasks.md) | Pointer to the task list, `docs/management/TASKS.md` | Moved |
| [Rx product](rx-product.md) | Prescription products: why a doctor comes first, assessment, sign up, recommendation, buying | Complete as a mockup, except the next pack after a check-in |
| [Rx product tasks](rx-product-tasks.md) | Pointer to the task list, `docs/management/TASKS.md` | Moved |

## Where to start

| You are | Read | Use it to |
| --- | --- | --- |
| Project owner | The diagrams, then Improvements and Open questions | Confirm the rules, and see what is built |
| Developer | Flow, States, Files and Rules | Find the code, and cover every state |
| Designer | Goal, Entry points and States | Design each state, including the empty and waiting ones |
| AI agent | This file, then the Markdown file of the flow you change | Follow the Rules, and update the file in the same change |

## Adding a flow

1. Create `flows/<name>.md` with these sections: Goal, Entry points, Flow, States, Files, Rules.
2. Mark every step that is not real yet as **Placeholder**. In a diagram, give it the class `planned`, which draws it dashed.
3. Add the file to the table under All flows. This also adds it to `/flows`.
4. Update the file in the same change as the code.
