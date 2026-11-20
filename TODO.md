# TODO - ExperienceConceptPage card overhaul

## Step 1: Scope the change

- Target: hero showcase cards (the 4 featured destination cards) in `ExperienceConceptPage.jsx` + styles in `ExperienceConceptPage.css`.

## Step 2: Update React rendering logic

- On mobile (<760px): render only 2 cards (Danau Biru + Penimproh Datu Bajang).
- On desktop: render all 4 cards.

## Step 3: Refactor card DOM anatomy

- Replace current structure (img absolute + overlay + absolute content) with an encapsulated layout:
    - Outer card frame: translucent dark acrylic panel with thin semi-transparent border, inner padding ~16px.
    - Image: top area with its own rounded corners, not bleeding to edges.
    - Text: moved below image, inside solid dark area; never overlap photo.

## Step 4: Implement floating micro-interaction

- Add keyframes for gentle vertical floating (Y translate ~5–8px), duration 3–4s, ease-in-out infinite.
- Apply staggered `animation-delay` per card so they float asynchronously.

## Step 5: CSS responsive fixes

- Ensure cards are centered vertically on mobile and do not stretch full width.
- Maintain gaps/outer margins so forest background is visible.

## Step 6: Verify build

- Run Vite dev/build or refresh the homepage route.
- Check desktop + mobile breakpoints for layout correctness.
