# Deviations of round R01 — timeline rachadura (#86)
<!-- Every divergence between what was planned and what was implemented.
     An undeclared deviation is the embryo of contradictory documentation. -->

## Deviation 1 — Solution replaced by the author's own
- **Planned:** Fix the rachadura visibility via the flow's implementation rounds (specialist SCSS: z-index → description min-height → content packing).
- **Implemented:** Full revert of the rounds' code — the timeline SCSS returned to its pre-demand state (blob d191946), the only surviving change at the time (the round-2 `min-height: 10.5rem` on the even description) removed — and verbatim application, without the comments, of the CSS provided by the demand's author: `.home-timeline-section #cool_timeline_1 .ctl-story.even .ctl-content { padding-top: 30px !important; }` and `.home-timeline-section #cool_timeline_1 .ctl-media img.story-img { width: 100% !important; height: auto !important; aspect-ratio: 16 / 9; object-fit: cover !important; object-position: center !important; display: block; }`, appended at root level of `themes/observatorio-caso-braskem/assets/scss/9-overrides/6.cool-timeline.scss` (commit 301875f).
- **Reason:** "sua solução ficou ruim e demorou demais" (demand's author, 2026-11-30).
- **Decision registered at:** issue #86 (execution comment "reversão total + solução própria", 2026-11-30).
- **Reference document updated:** this repo has no `docs/reference/` yet — from this round on, the applied CSS in `6.cool-timeline.scss` (commit 301875f) is the reference behavior for the home timeline block; the round's record lives in #86.
