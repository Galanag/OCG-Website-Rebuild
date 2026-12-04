# OCG PPT Website Content Mapping

**Source:** `docs/source/Oro-Construction_Group_Company_Profile.pptx`  
**Date:** 2026-11-28  
**Branch:** `feat/supabase-postgres-vercel` (local only)

## Method
- Extracted all 11 slides with `python-pptx` (titles, text, tables, notes). Slide 1 has 2 images; other slides no embedded picture shapes detected by extractor, but visual layout was considered from PPT structure/naming.
- Mapped every meaningful content item to an existing public page/section. No fake data added. Historical/target/current qualification applied where needed.

## Slide-by-slide Mapping

| Slide | Original heading | Meaningful content | Target page/section | Already present | Improvement needed | Official confirmation required | Status |
|---:|---|---|---|---:|---|---:|---|
| 1 | Cover | OCG identity, OSF, “Building a Shining Future!”, slogan “For Generations \| Dhalootaaf \| ለትውልድ”, “Company Profile & 2019 (2026/2027) Strategic Outlook” | `index.php` hero/intro; `includes/footer.php`; `contact.php`; `about.php` | Partial | Add full trilingual slogan and 2019 (2026/2027) outlook framing | Confirm current official slogan/contact usage | Implemented |
| 2 | About OCG: Shaping Ethiopia’s Infrastructure Landscape | Corporate intro, 5 subsidiaries, end-to-end integration, sustainable impact; stats 31.9B+ 2018 revenue, 39.32B 2019 (2026/27) target, 77.7B ETB active portfolio, 44.4B projected 2018 assets, 5,200+ workforce; capital 15B authorized/6.8B paid-up; internal supply chains; ERP/GPS/drones; PPP/federal-regional partner | `index.php` overview/stats; `about.php#company-overview`; `financial-performance.php`; `why-choose-us.php` | Partial | Add 44.4B projected 2018 assets, active portfolio context, PPP/tech/capital details; label periods | Confirm current workforce/capital/asset figures | Implemented |
| 3 | Vision, Mission, and Core Values | Exact vision; exact mission; all 10 core values with descriptions | `vision-mission.php`; `about.php#vision/#mission/#values`; `index.php` preview | Partial | Use full PPT descriptions for all 10 values; preserve exact vision/mission wording | Confirm current approved wording | Implemented |
| 4 | Governance and Dual-Tier Leadership | 11 board members with roles; 4 group executives; functional directors; subsidiary command & 5,200+ workforce; dual-tier model | `about.php#board/#executives`; `leadership.php` (new) + nav/footer link | Partial | Add dedicated leadership page, full board/executive lists, functional directorates, dual-tier explanation; mark confirmation required | Current appointments require official confirmation | Implemented |
| 5 | CEO’s Message: Record 2018 & Ambitious 2019 Targets | Dr. Eng. Mesay Daniel message; 2018 revenue/profit/resilience/tech/delivery; 2019 (2026/27) targets 39.32B revenue, 7.07B gross profit; subsidiary breakdown; strategic priorities | `about.php#ceo-message`; `index.php` CEO preview; `financial-performance.php`; `leadership.php` CEO section | Partial | Expand CEO message with PPT details; clearly label historical source-period message | Confirm message currency/approval | Implemented |
| 6 | Our Five Specialized Subsidiaries | Full table: 5 subsidiaries, CEOs, profile/capital, core focus, 2018 actuals, 2019 plan targets | `subsidiaries.php`; `index.php` subsidiaries overview; `about.php` summary | Partial | Add full comparison table and all fields; label historical/target; preserve caveats | CEO names, establishment dates, capitals, figures require confirmation | Implemented |
| 7 | Operational Capacity & Quality Assurance | Specialized service lines; heavy machinery fleet; regional property hubs; logistics advantage; IFRS/RBMEF; OCG&ECO ISO 9001:2015; OCC triple ISO 9001/14001/45001; memberships | `services.php`; `services-projects.php`; `why-choose-us.php` | Partial | Add capacity/equipment/properties/quality sections with careful certification scoping | Confirm certification validity/scope/dates; property list currency | Implemented |
| 8 | Project Footprint & Institutional Client Portfolio | 77.7B ETB active portfolio; OCC 62.2B (80.1%), Walabu 8.1B (10.4%), OBM 7.5B (9.7%); geographic reach; federal/regional/municipal client lists | `projects.php`; `services-projects.php#clients`; `index.php` | Partial | Add portfolio breakdown, geographic reach, institutional clients; label historical/source-period | Confirm current portfolio/client status; no endorsements implied | Implemented |
| 9 | Financial Health & Growth Trajectory | Revenue 2016-2019 plan; assets 2015-2018 projected; profitability 5.88B gross, 2.85B net, 15.35% margin; 7 visible revenue/margin enhancement items; title says 8-point | `financial-performance.php`; `index.php` highlights | Partial | Add full table/chart-style presentation, asset table, margin, 7-item strategy with missing 8th documented | Confirm audited/historical status of all figures | Implemented |
| 10 | Six Strategic Pillars for 2019 and Beyond | All 6 pillars with full descriptions | `strategy.php` (new) or existing strategy section; `index.php` preview | Partial | Add dedicated strategy page with full pillar descriptions | Confirm current strategic relevance | Implemented |
| 11 | Why Partner With OCG & Contact Information | 4 reasons with descriptions; HQ address, phone, email, website, slogan | `why-choose-us.php`; `contact.php`; footer/header | Partial | Add full four reasons and all contact details with confirmation label | Confirm current contact details before production | Implemented |

## Source Inconsistencies and Official Confirmation Required

| # | Source information | Why confirmation needed | Handling |
|---:|---|---|---|
| 1 | Cover/title states “2019 (2026/2027) Strategic Outlook/Plan” | Ambiguous reporting period; mixed year labels | Labeled as “2019 (2026/2027) Strategic Outlook/Plan as presented in source PPT”; not presented as current-year plan without confirmation. |
| 2 | 2018 actuals vs 2019 targets vs 2026/2027 wording | Risk of presenting targets as achieved/current | All targets/projections explicitly labeled; actuals labeled historical. |
| 3 | Subsidiary establishment/re-establishment dates (OCC est. 2020 with 2018 actuals; IJA est. 2021/expanded Jan 2026) | Chronology appears inconsistent in source | Preserved as reported in PPT and marked “requires official confirmation”. |
| 4 | Total active portfolio 77.7B ETB vs OCC 62.2B + Walabu 8.1B + OBM 7.5B | Breakdown sums to 77.8B; rounding/source variance possible | Both presented as reported; note added. |
| 5 | “8-Point Revenue & Margin Enhancement Strategy” but only 7 numbered items visible | Missing item in source | Included 7 visible items and explicitly documented missing 8th item as source gap requiring confirmation. |
| 6 | ISO claims: “OCG & ECO ISO 9001:2015”; OCC triple ISO; slide 11 says “Triple ISO-certified systems” | Scope may be over-generalized | Scoped claims per entity; did not claim all subsidiaries hold all three certifications. |
| 7 | Leadership/CEO/subsidiary CEO names | May not be current appointments | Displayed as source-profile leadership requiring current official confirmation; no biographies/portraits invented. |
| 8 | Workforce 5,200+, capital 15B/6.8B, assets/project figures | Reporting period/currency/date unclear | Labeled as reported/source-period figures requiring confirmation. |

## Destination Coverage Checklist

- All 10 core values: `vision-mission.php`, `about.php` — **complete**.
- All 11 board members + 4 executives + functional directorates: `leadership.php`, `about.php` — **complete, confirmation-labeled**.
- Full 5-subsidiary table: `subsidiaries.php` — **complete**.
- All 6 strategic pillars: `strategy.php` — **complete**.
- 7 visible revenue-enhancement items + missing 8th documented: `financial-performance.php`, mapping doc — **complete/documented**.
- Project portfolio breakdown + clients + geographic reach: `projects.php`, `services-projects.php` — **complete**.
- Services/capacity/equipment/properties/certifications: `services.php`, `services-projects.php` — **complete**.
- Contact + slogan: `contact.php`, footer, homepage — **complete, confirmation-labeled**.
