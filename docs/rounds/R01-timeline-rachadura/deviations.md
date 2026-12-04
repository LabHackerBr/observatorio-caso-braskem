# Deviations of round R01 — timeline rachadura (#86)
<!-- Every divergence between what was planned and what was implemented.
     An undeclared deviation is the embryo of contradictory documentation. -->

## Deviation 1 — Solution replaced by the author's own
- **Planned:** Fix the rachadura visibility via the flow's implementation rounds (specialist SCSS: z-index → description min-height → content packing).
- **Implemented:** Full revert of the rounds' code — every change of this demand was removed from the timeline SCSS (on the demand's branch the file returned to the pre-demand blob d191946; develop additionally carries the other front's page-rachadura hunk `af6e1d6`, which entered via the origin/develop pull on 2026-11-30 ~14:50 and is intentionally preserved — it targets the "Linha do tempo" page, not the home section) — and verbatim application, without the comments, of the CSS provided by the demand's author (first application in 301875f, replaced the same day by the author's consolidated version in commit 6cc2a19): media standardization (`img.story-img` width 100%, height auto, `aspect-ratio: 16/9`, `object-fit: cover`), desktop ≥768px `padding-top: 30px` on the even content, mobile ≤767px block (odd `padding-bottom: 36px`, even `padding-top: 36px`, refined title/description typography, slider container/wrapper `height: auto` + `padding-bottom: 24px`), appended at root level of `themes/observatorio-caso-braskem/assets/scss/9-overrides/6.cool-timeline.scss`.
- **Reason:** "sua solução ficou ruim e demorou demais" (demand's author, 2026-11-30).
- **Decision registered at:** issue #86 (execution comments "reversão total + solução própria" and "versão consolidada", 2026-11-30).
- **Reference document updated:** this repo has no `docs/reference/` yet — from this round on, the applied CSS in `6.cool-timeline.scss` (commit 6cc2a19) is the reference behavior for the home timeline block; the round's record lives in #86.
