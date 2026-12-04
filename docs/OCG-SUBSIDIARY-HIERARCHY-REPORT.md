# OCG Subsidiary Hierarchy Report

**Date:** 2026-11-28

## Objective
Redesign the homepage “Our family” section into a professional OSF/OCG/five-subsidiary corporate hierarchy, using authentic assets where available and configurable fallbacks where not.

## Implementation
- **File:** `index.php` (homepage section `#subsidiaries`).
- **Structure:** Level 1 OSF institutional context card; connector; Level 2 OCG group card; connector/head; Level 3 five subsidiary cards in responsive grid.
- **OSF card:** uses `assets/img/osf-logo.png` extracted from supplied PDF page 2. Displays “Oromia Sovereign Fund” and slogan “For Generations | Dhalootaaf | ለትውልድ”. Copy states “Institutional identity shown in the supplied OCG profile materials” and section note avoids claiming legal ownership/parent/shareholder relationship because PDF does not explicitly establish it.
- **OCG card:** uses existing `assets/img/ocg-logo.svg`; dark green group-platform card.
- **Subsidiary cards:** data-driven from `includes/data.php` (`$subsidiaries`). Each card includes logo/fallback, acronym, full name, specialization, brief description, and “Explore subsidiary” link to `subsidiaries.php#<key>`.

## Logos
| Entity | Asset | Status |
|---|---|---|
| OSF | `assets/img/osf-logo.png` | Extracted from PDF p2, converted/resized for web |
| OCG | `assets/img/ocg-logo.svg` | Existing authentic repo asset |
| OCC | `assets/img/occ-logo.png` | Extracted from PDF p10 jp2, converted to PNG |
| OBM | — | Missing official logo; typographic fallback `OBM` |
| Walabu | `assets/img/walabu-logo.png` | Extracted from PDF p12 jp2, converted to PNG |
| ECO | — | Missing official logo; typographic fallback `ECO` |
| IJA | — | Missing official logo; typographic fallback `IJA` (p13 image inspected, no confident standalone logo extraction) |

## Styling
- Added styles in `assets/css/site.css` under “Group hierarchy / About redesign additions”.
- Desktop: centered OSF/OCG cards, connector lines, 5-column subsidiary grid with top connector rule.
- Mobile/tablet: stacks cards; connectors simplify; grid becomes 3/2/1 columns via breakpoints.
- Hover: subtle lift/shadow/border only.

## Data Integrity
- No legal OSF ownership claim made.
- No invented logos.
- Subsidiary descriptions/specializations centralized in `includes/data.php`; used by homepage and subsidiaries page.
- Historical figures in descriptions are source-profile context and should be confirmed.

## Remaining
- Obtain official OBM, ECO, IJA logos and set `logo` paths in `includes/data.php`.
- Confirm OSF legal relationship wording with OCG before any ownership statement.
- Browser visual QA at desktop/mobile widths not executed in this pass.
