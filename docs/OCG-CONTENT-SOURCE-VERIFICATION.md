# OCG Content Source Verification

**Date:** 2026-11-28  
**Primary source:** `docs/source/OCG-Profile-Nw.pdf` (35-page “OCG Profile Nw” / annual-report-style company profile, copied from `/home/gal/Downloads/Telegram Desktop/OCG Profile Nw.pdf`).  
**Secondary/existing sources:** existing website content, `backend/prisma/corporate-content.ts`, `includes/data.php`, prior PPT integration docs.

## Use Rules
- New PDF takes priority where it provides more detailed/updated source text.
- Historical and current figures are **not** merged silently. All historical/target figures must carry reporting-period labels.
- Leadership, certifications, memberships, contacts, and legal relationships require official confirmation before being presented as current fact.
- No facts invented to fill gaps.

## Information Used (PDF-grounded)

| Area | Information used | PDF page(s) | Status |
|---|---|---:|---|
| Corporate intro | OCG as prominent construction/real estate development organization in Ethiopia; five specialized subsidiaries; sustainable practices/innovation; end-to-end integration | 4, 17 | Used with confirmation caution |
| Vision | “OCG aspires to be East Africa’s premier green infrastructure and development group…” | 5 | Used verbatim |
| Mission | “To drive regional prosperity…” | 5 | Used verbatim |
| Values | 10 values: Green Stewardship, Accountability, Professionalism, Ethics & Compliance, Excellence, Resilience, Innovation, Collaboration, Leadership, Value for Money | 5 | Used; explanations drafted from source themes, need confirmation |
| Governance | Board members; CEO; 3 Deputy CEOs; functional directorates; subsidiary CEO structure | 6,7,8,9,10-15 | Source-reported; appointment dates/current status unconfirmed |
| Workforce | 5,200+ employees / 5,200 employees | 8 | Historical/source figure; confirm current |
| Portfolio | 77.7B ETB ongoing projects; OCC 62.2B, Walabu 8.1B, OBM 7.5B | 24,26? (24 states 77.7/62.2/8.1/7.5) | Source-period figure; confirm current |
| Financials | 2018 revenue 31.9B+, GP 5.88B, NP 2.85B; targets 39.32B/7.07B; assets/capital figures | 7,26,27 | Historical/target; confirm |
| Capabilities | Infrastructure, engineering, roads/bridges, water/drilling/irrigation, dams/hydropower, buildings/industrial parks, materials/equipment, urban planning, real estate, tourism/hospitality | 17,19,20 | Used |
| Technology | ERP, GPS, drones, IFRS, RBMEF, machinery maintenance, integrated supply chain | 7,18,19 | Distinguish existing vs planned; confirm |
| QHSE | ISO 9001:2015 (ECO/OCG/OCC per text), ISO 14001:2015, ISO 45001:2018 (OCC) | 18,21 | Entity scope/validity unconfirmed |
| Presence | Addis Ababa, Adama, Ambo, Arjo, Metu, Dukem, Langano; offices/warehouses/hotels | 20 | Do not claim every facility in every location |
| Sustainability | Green construction, environmental stewardship, eco-friendly materials, responsible waste management, community/social/economic well-being | 29 | No invented CSR projects |
| Contact | Bole Michael Next to Airport Cargo; +25199 434 4127; OCG2021@gmail.com; https://www.ocg.et/ | 35 | Confirm official/current |
| OSF branding | “For Generations | Dhalootaaf | ለትውልድ” and OSF logo shown | 2 | **Legal ownership relationship not explicitly established in PDF** |

## Conflicts / Confirmation Required

| Item | Issue | Action |
|---|---|---|
| OSF–OCG legal relationship | PDF shows OSF branding/slogan but does not explicitly state legal ownership/parent/shareholder relationship. | Homepage/About present OSF as institutional/group context only; no ownership claim made. |
| IJA chronology | PDF states “Established in 2021...” but also reports IJA 2018 revenue/GP in performance tables. | Do not present 2018 IJA financials as verified without clarification; label conflict in docs and avoid asserting as confirmed fact on key public claims. |
| 2019 plan vs 2026/2027 target | PDF labels “2019 Plan” in some sections and “2026/2027 fiscal year” in others; figures overlap/confuse. | Label as source-reported plan/target; confirm fiscal period. |
| Leadership currency | Board/CEO/deputies/subsidiary CEOs listed without appointment dates. | Label “source profile; confirm current appointment/status”. |
| ISO validity/scope | Standards listed, but validity dates/cert numbers/entity coverage unclear. | “Reported in source profile; verify current validity and scope.” |
| Workforce/portfolio/capital | 5,200+, 77.7B ETB, 15B/6.8B capital, 44.4B projected assets etc. | Keep reporting-period/source qualifiers. |
| Contact details | PDF contact differs in some formats from prior site data. | Keep configurable; confirm official. |
| Missing 8th revenue strategy | PDF page 27 lists 1-8 in text extraction but item 8 appears as “Cost Optimization”? (extracted shows 8 items incl. Cost Optimization). | Verify exact 8th item against source visual. |

## Missing Official Logos / Assets
- **Available in repo/PDF extraction:** OCG logo (`assets/img/ocg-logo.svg`), OSF logo extracted from PDF p2 (`assets/img/osf-logo.png`), OCC logo extracted from PDF p10 (`assets/img/occ-logo.png`), Walabu logo extracted from PDF p12 (`assets/img/walabu-logo.png`).
- **Missing official logo assets:** OBM Construction Share Company, Engineering Corporation of Oromia (ECO), IJA Developers. Homepage/subsidiaries use branded typographic fallback tiles until verified logos supplied.
- **IJA:** page 13 contains imagery; no clear standalone official logo file extracted with confidence. Treat as missing official logo.

## Implementation Notes
- `includes/data.php` centralized subsidiary data (name, short, specialization, description, logo path, URL, mark).
- Homepage hierarchy uses OSF logo, OCG logo, and five subsidiary cards with authentic/fallback logos.
- About page rebuilt with source-qualified statements and no invented CSR/project/certification claims.
