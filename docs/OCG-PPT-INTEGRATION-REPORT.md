# OCG PPT Integration Report

**Date:** 2026-11-28  
**Source:** `docs/source/Oro-Construction_Group_Company_Profile.pptx` (11 slides, copied locally for inspection)  
**Branch:** `feat/supabase-postgres-vercel`  
**Constraints:** Local only; no commit/push/deploy/DB mutation; no credentials exposed.

## Slide-by-slide Completion Matrix

| Slide | PPT heading | Integration target | Status | Notes |
|---:|---|---|---|---|
| 1 | Cover / identity | `index.php`, `contact.php`, footer | Complete | Added trilingual slogan “For Generations \| Dhalootaaf \| ለትውልድ”; “Building a Shining Future!” present; 2019 (2026/2027) outlook framing included. |
| 2 | About OCG / Shaping Ethiopia’s Infrastructure Landscape | `index.php`, `about.php`, `projects.php`, `financial-performance.php` | Complete | Included 5 subsidiaries, end-to-end integration, sustainable impact, 31.9B+ 2018 revenue, 39.32B 2019 (2026/27) target, 77.7B active portfolio, 44.4B projected 2018 assets, 5,200+ workforce, 15B/6.8B capital, ERP/GPS/drone, PPP/federal-regional role. All source-period labeled. |
| 3 | Vision, Mission, and Core Values | `vision-mission.php`, `about.php` | Complete | Exact vision and mission included; all 10 core values with descriptions included. |
| 4 | Governance and Dual-Tier Leadership | `leadership.php`, `about.php` | Complete | All 11 board members, 4 executives, 8 functional directorates, dual-tier model and 5,200+ shared talent pool included. Marked confirmation required. |
| 5 | CEO’s Message: Record 2018 & Ambitious 2019 Targets | `about.php#ceo-message`, `financial-performance.php`, `strategy.php` | Complete | Historical CEO message context integrated; 2018 achievements, 31.9B+ revenue, 5.88B gross, 2.85B net, resilience, ERP/GPS/drones, delivery highlights, 2019 targets and subsidiary breakdown represented; clearly labeled historical. |
| 6 | Our Five Specialized Subsidiaries | `subsidiaries.php`, `includes/data.php` | Complete | Full 5-subsidiary comparison table with CEO, profile/capital, core focus, 2018 actuals, 2019 plan targets. Detail cards retained. Chronology inconsistencies flagged. |
| 7 | Operational Capacity & Quality Assurance | `services-projects.php`, `services.php`, `why-choose-us.php` | Complete | Mega-infrastructure/technical/lab/manufacturing-hospitality service lines; heavy machinery fleet; regional property hubs; logistics advantage; IFRS/RBMEF; OCG&ECO ISO 9001:2015; OCC triple ISO 9001/14001/45001; memberships. Certification scope carefully qualified. |
| 8 | Project Footprint & Institutional Client Portfolio | `projects.php`, `services-projects.php` | Complete | 77.7B ETB active portfolio; OCC 62.2B (80.1%), Walabu 8.1B (10.4%), OBM 7.5B (9.7%); geographic reach; federal/regional/municipal client lists. No endorsements implied. |
| 9 | Financial Health & Growth Trajectory | `financial-performance.php` | Complete | Revenue 2016/2017/2018 actuals and 2019 plan; assets 2015-2018 projected; 2018 gross 5.88B, net 2.85B, margin 15.35%; 7 visible revenue/margin enhancement items included; missing 8th explicitly documented. |
| 10 | Six Strategic Pillars for 2019 and Beyond | `strategy.php`, nav/footer | Complete | All 6 pillars with full descriptions included on dedicated strategy page. |
| 11 | Why Partner With OCG & Contact Information | `why-choose-us.php`, `contact.php`, footer | Complete | 4 reasons with full descriptions; HQ address, phone, email, website, slogan included; contact details labeled for confirmation. |

## Pages Created/Improved
- Created: `leadership.php`, `strategy.php`.
- Improved: `index.php`, `subsidiaries.php`, `services.php`, `services-projects.php`, `projects.php`, `financial-performance.php`, `why-choose-us.php`, `contact.php`, `vision-mission.php`, `about.php` (reviewed/retained), `includes/header.php`, `includes/footer.php`, `includes/data.php`.
- Docs: `docs/OCG-PPT-WEBSITE-CONTENT-MAPPING.md`, `docs/OCG-PPT-INTEGRATION-REPORT.md`, `docs/OCG-PPT-UNVERIFIED-INFORMATION.md` (this run).

## Visual/UX Notes
- Added responsive comparison table for subsidiaries and financial tables with horizontal overflow handling.
- Preserved existing brand/CSS system; no framework replacement.
- No screenshots of slides used as content; no fake portraits/certificates/project photos added.

## Gaps / Blockers
- Source PPT has 8-point strategy title but only 7 visible items — documented, not invented.
- Several source inconsistencies require OCG confirmation (see mapping/unverified docs).
- No browser visual matrix executed in this pass; only lint/build checks run.
