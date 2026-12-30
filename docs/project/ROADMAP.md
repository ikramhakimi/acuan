# Roadmap

Order of the milestones, for a mockup: what people see comes first. The tasks and their status are in [TASKS](../management/TASKS.md).

| Order | Milestone | Done when | Why here |
| --- | --- | --- | --- |
| 1 | M1. Account pages | Each state shows one clear next step, or says when the client will hear from the clinic | The biggest gap in a demo. Uses sample orders first |
| 2 | M2. Demo controls | Every client page can preview its states in two clicks, without the dashboard | Shows each state without waiting. The states of M5 are added there |
| 3 | M3. Fix what gets in the way of a demo | All ways to log in or sign up end on the assessment sent page, with the answers saved | A visitor who clicks Google should not be sent back to the questions |
| 4 | M4. Rx product (M4a to M4d) | After the doctor recommends an Rx product, the client can buy it from the account | Needs the assessment result in the account |
| 5 | M5. After delivery | A client can go from delivery to a second order, for an everyday and an Rx product, and the demo controls open each new state | Needs orders, cards and the Rx rule |
| 6 | M6. Supporting pages | Every link on the client side leads somewhere | Can move to any point |
| 7 | M7. Final check | Both flows are walked through in every state | After every page exists |
| 8 | M8. Edge cases, if there is time | The cases a demo rarely shows also work | A mockup can be shown without them |

## Points, model and effort

The main choice for each milestone. Each task has its own Size, Model and Effort in [TASKS](../management/TASKS.md). These are
recommendations, not test results: the owner may choose another for any task.

| Milestone | Points | Main model | Effort |
| --- | --- | --- | --- |
| M1. Account pages | 30 | claude-opus-5-6 | high |
| M2. Demo controls | 10 | gpt-6.3-astra | high |
| M3. Fix what gets in the way of a demo | 5 | gpt-6.2-sol | medium |
| M4. Rx product | 18 | gpt-6.3-astra | high for rules, medium for the rest |
| M5. After delivery | 14 | claude-opus-5-6 for pages, gpt-6.3-astra for logic | high |
| M6. Supporting pages | 4 | gpt-6.2-sol | low |
| M7. Final check | 4 | claude-opus-5-6 | high |
| M8. Edge cases, if there is time | 2 | gpt-6.2-sol | medium |

New pages go to Claude because the owner rejected the look of the first account page, which Codex built with effort high.

After M1 the account can be shown to the clinic. The clinic's own decisions (TASK-043 to TASK-045) do not stop the mockup.
