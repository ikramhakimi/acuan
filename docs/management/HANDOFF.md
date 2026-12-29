# Handoff

29 December 2026, branch `sites-RRClinic`, with the account pages committed.

- **Completed:** TASK-007, 011, 012, 016, 071 and 072: the account pages, Log Out and the account menu. The overview, orders,
  assessments and prescriptions pages show demo records to every client, at the owner's request. Keep them.
- **Completed, not committed:** TASK-008, product state helper. Commit it before the next task that changes the account files.
- **Next step:** write the spec of TASK-013, assessment result page, and ask for approval.
- **Check before planning TASK-024:** TASK-071 already limits the cart to one pack and refuses a prescription product without an
  active prescription. Its third part, removing these products on Log Out, closed TASK-025.
- **Waiting for the owner:** the commit of TASK-008, and the points under
  "Not decided" in [REQUIREMENTS](../project/REQUIREMENTS.md).
- **Runs:** the owner chose effort high for TASK-011. The default is medium, from `~/.codex/config.toml`.
