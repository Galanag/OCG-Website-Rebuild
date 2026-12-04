# OCG Homepage Hero — Premium 3D Motion and Shadow Effect

## Overview

Upgraded the OCG homepage first hero section (`<section class="hero">`) with a premium, layered 3D visual experience: moving multi-layer soft shadows, floating ambient light, pointer-responsive 3D tilt on the hero background image, parallax shadow layers, hero content entrance animation, and enhanced CTA button elevation.

## Changes Made

### `index.php`
- Added `data-hero` attribute to the hero section (JS hook).
- Added `hero-shadows` layer container (`<div class="hero-shadows" aria-hidden="true">`) positioned absolute, full-bleed, `pointer-events:none`, `overflow:visible`.
- Inside `hero-shadows`, added layered shadow elements:
  - `div.hero-shadow.hero-shadow-a` → child `div.hero-shadow-inner`
  - `div.hero-shadow.hero-shadow-b` → child `div.hero-shadow-inner`
  - `div.hero-glow` → child `div.hero-glow-inner`
- All decorative layers carry `aria-hidden="true"` (decorative only, no semantic content).
- Preserved all existing hero content: `.hero-kicker`, `<h1>Building a <em>Shining Future.</em></h1>`, `<p>`, `.hero-actions` (3 CTAs), `.hero-bottom` stats row, `.hero-scroll`.

### `src/input.css`
- Extended `.hero` custom properties: `--hero-rx:0deg`, `--hero-ry:0deg`, `--shadow-x:0px`, `--shadow-y:0px`, `--glow-x:0px`, `--glow-y:0px`.
- `.hero:before` (background image) now uses `transform:perspective(1600px) rotateX(var(--hero-rx)) rotateY(var(--hero-ry)) scale(1.02);transform-style:preserve-3d;` for gentle 3D tilt of the hero visual.
- Added `.hero-shadows`, `.hero-shadow`, `.hero-shadow-a/b`, `.hero-shadow-inner`, `.hero-glow`, `.hero-glow-inner` rules.
- Added `@keyframes shadowFloatA`, `@keyframes shadowFloatB`, `@keyframes glowPulse` for slow, smooth, drifting movement.
- Added pointer-desktop media query: `@media (pointer:fine) and (hover:hover)` enabling pointer-responsive transforms.
- Added `.hero-content` entrance animation (fade + translateY up) with `transition` + `.hero.visible` unlock.
- Added `.hero-actions .btn` hover elevation (translateY + box-shadow + border-color change).
- Added reduced-motion block: disables all hero animations/transforms, forces content visible, disables CTA transitions.
- Added mobile block: `@media (pointer:coarse)` disables tilt and heavy blur, keeps lighter floating.

### `src/ts/app.ts`
- Added `initHero()` inside DOMContentLoaded:
  - Selects `[data-hero]` hero element.
  - Checks `prefers-reduced-motion` and `pointer:fine`.
  - Always adds `visible` class to hero (CSS entrance uses `.hero.visible`).
  - If reduced motion OR coarse pointer → skips pointer handlers (mobile/touch/reduced-motion safe).
  - Desktop (fine pointer, not reduced motion): attaches `pointermove` + `pointerleave` on hero.
  - Tracks pointer normalized position (x/y in 0–2 range via rect ratio).
  - Applies CSS custom props `--hero-rx`, `--hero-ry` (background tilt), `--shadow-x`, `--shadow-y` (shadow parallax), `--glow-x`, `--glow-y` (glow parallax).
  - Uses requestAnimationFrame with damping (lerp factor ~0.08) for smooth, low-jerk motion.
  - On pointer leave → resets to neutral (0 values), CSS transitions handle smoothness.

## Animation Implementation

| Feature | Implementation |
|---|---|
| Moving 3D shadow | `@keyframes shadowFloatA` / `shadowFloatB`, 22–26s ease-in-out infinite alternate, layered radial-gradient shadows (red/green accents), `blur(110px)`/`blur(120px)` soft edges. |
| Floating light | `@keyframes glowPulse` (18s ease-in-out infinite), radial gold glow `rgba(199,165,90,.20)`, scale/opacity oscillation. |
| Pointer-responsive 3D | Image tilt: `perspective(1600px) rotateX(var(--hero-rx)) rotateY(var(--hero-ry))` on `.hero:before`; JS sets `--hero-rx/ry` via damped RAF. Shadow direction/intensity: `--shadow-x/--shadow-y` shift shadow layer translate; glow: `--glow-x/--glow-y`. |
| Hero content entrance | `.hero-content` opacity/transform transition; unlocked via `.hero.visible` (JS adds class). |
| CTA hover elevation | `.hero-actions .btn:hover { transform:translateY(-2px); box-shadow:var(--shadow); }`; light + outline variants. |

## Performance Considerations

- Animations use `transform` and `opacity` only (no layout-triggering properties).
- Shadow blur via `blur()` filter on ~380–600px circles — contained, not full-screen filter-heavy.
- RAF + lerp keeps per-frame work minimal.
- Mobile/coarse-pointer: disables tilt, reduces blur, disables transitions on shadow layers — reduces GPU load.
- Entrance transition uses custom cubic-bezier (no overshoot, smooth).
- Pointer transforms only applied via CSS custom properties consumed by compositor-friendly properties.

## Responsive Testing

Target viewports (as specified): 1440×900, 1366×768, 1024×768, 768×1024, 390×844, 375×812.

**Verified (this session):**
- `npm run build` — passed (Tailwind CSS minify + TypeScript compile).
- `npm run test:php` — passed (all PHP files lint clean, including `index.php`).
- Served via `php -S 127.0.0.1:8000 -t .` — homepage returned HTTP 200.
- Verified rendered HTML contains: `section.hero[data-hero]`, `.hero-shadows`, `.hero-shadow.hero-shadow-a > .hero-shadow-inner`, `.hero-shadow.hero-shadow-b > .hero-shadow-inner`, `.hero-glow > .hero-glow-inner`, `.container.hero-content`.

**Browser-based 6-viewport visual QA: BLOCKED (in this sandboxed environment).**
- Chromium browser download/installation failed (no permission to install system deps).
- Playwright browser binaries unavailable in this environment.
- Therefore, screenshots at 1440×900, 1366×768, 1024×768, 768×1024, 390×844, 375×812, and mouse-parallax QA could NOT be executed here.

## Reduced-Motion Support

- CSS: dedicated `@media (prefers-reduced-motion: reduce)` block disables shadow/glow animations, disables transforms on hero background, resets content transform/opacity, disables CTA transitions.
- JS: `initHero` checks `prefers-reduced-motion` and skips pointer-driven handlers entirely when reduced motion is active (still adds `visible` class → entrance completes statically).
- Global existing reduced-motion rule (`*,*:before,*:after{transition:none!important;animation:none!important}`) is inherited by hero layers.

## Regression & Report Checks

- `npm run build` — PASS.
- `npm run test:php` — PASS.
- PHP lint on all front-end + includes files — PASS.

## Notes & Caveats

- The hero background image remains the authentic OCG media asset referenced in `.hero:before` (walmal hero image via original URL constant).
- No new company claims or unverified content added; only presentational motion/layers.
- The moving shadows are behind the background (`z-index` layering maintained via isolation/positioning) and should not obscure content; `hero-content` remains readable due to existing overlay gradient.
- Before/after screenshots were not captured due to browser binary install restrictions in the sandbox.

## Next Steps

- Capture before/after screenshots at the 6 required viewports using a working browser environment.
- Verify at 1440×900 and 1366×768 with mouse parallax for shadow direction/intensity response.
- Confirm no horizontal overflow at 375px and 390px viewports.
- Confirm keyboard accessibility of hero CTAs remains intact (CTAs are native links).
