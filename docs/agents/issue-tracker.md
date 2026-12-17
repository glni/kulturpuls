# Issue tracker

Issues and specs live as Markdown files under `.scratch/`. Use one directory per feature.

- Spec: `.scratch/<feature>/spec.md`
- Implementation ticket: `.scratch/<feature>/issues/<NN>-<slug>.md`, numbered from `01`
- Triage: record the value in a `Status:` line near the top of the ticket. See `triage-labels.md`.
- Comments: append them under `## Comments` at the bottom of the ticket.

When a skill asks you to publish to the tracker, create the relevant file and any missing directories. When it asks you to fetch a ticket, open the file by path or find its number within the feature directory.

## Wayfinding

- Use `.scratch/<effort>/map.md` for notes, decisions, and open questions.
- Store each child ticket in `issues/<NN>-<slug>.md` under the effort directory.
- Record its kind in `Type:` and its progress in `Status:`.
- List blocking ticket numbers in `Blocked by:`. A ticket is unblocked when every listed ticket is `resolved`.
- Pick the first open, unblocked, unclaimed ticket by number. Set `Status: claimed` when taking it.
- On resolution, add `## Answer`, set `Status: resolved`, and link to the answer from `## Decisions so far` in the map.
