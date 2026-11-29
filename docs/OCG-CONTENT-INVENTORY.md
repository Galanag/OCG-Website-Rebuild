# OCG Content Inventory

**Date:** 2026-11-27  
**Rule:** Every published fact must be traceable to supplied OCG profile sources or existing verified site records. Unverified facts are omitted or marked `Awaiting confirmation`.

## Source Legend

| ID | Source | Notes |
|---|---|---|
| S1 | User-supplied OCG official profile text in project conversation | Primary migration reference provided by user |
| S2 | `Draft Oro-Construction_Group_Company_Profile-v2.pptx` (external to repo) | Historical 2018 actuals, 2019 plan labeled as 2019 (2026/2027), governance/operations |
| S3 | `OCG Profile Nw.pdf` (external to repo) | Newer profile; OCR/layout warnings noted in prior audit |
| S4 | Existing repository content/docs (`docs/OCG-CONTENT-SOURCE-AUDIT.md`, existing PHP content) | Used only where consistent with S1-S3; contradictions logged |

## Inventory

| Content item | Published value | Status | Source | Placement | Notes |
|---|---|---|---|---|---|
| Company name | Oro-Construction Group (OCG) | Current/brand | S1,S2,S3 | All pages | Preserve official spelling. |
| Tagline | Building a Shining Future | Current/brand | S1,S2,S3 | Home/About |  |
| OSF relationship | OCG operates under Oromia Sovereign Fund (OSF) | Current/profile | S1,S2,S3 | Home/About/Footer | Verify legal phrasing if needed. |
| OSF slogan | For Generations \| Dhalootaaf | Current/profile | S1 | Home/About |  |
| Subsidiaries count | 5 specialized subsidiaries | Current/profile | S1,S2,S3 | Home/About/Stats |  |
| Workforce | 5,200+ | Reported/profile | S1,S2,S3 | Home/About | **Not presented as real-time current**; label as reported/profile figure. |
| Active backlog | 77.7B ETB | Reported/profile | S1,S3 | Home/About/Financial | Reporting date not precisely stated; label as reported. |
| 2018 revenue | 31.9B+ ETB / 31.81B ETB in some sources | Historical 2018 | S1,S2,S3 | Home/About/Financial | Keep reporting period explicit; do not present as current. |
| 2019/FY plan revenue | 39.32B ETB | Target/FY 2026/27 plan | S1,S2,S3 | Home/Financial | **Target, not achieved.** |
| 2019/FY plan gross profit | 7.07B ETB | Target/FY 2026/27 plan | S1,S2,S3 | Financial | Target only. |
| Authorized/paid-up capital | 15B ETB authorized, 6.8B ETB paid-up | Reported/profile | S1 | Home/About | Label as reported/profile. |
| Vision | East Africa’s premier green infrastructure and development group | Current/profile wording | S1,S2,S3 | About/Vision-Mission | Use exact source wording where available. |
| Mission | Affordable, accessible, green, value-driven solutions | Current/profile wording | S1,S2,S3 | About/Vision-Mission | Verify exact full text before final publish. |
| Core values | 10 values | Current/profile | S1,S2,S3 | About/Vision-Mission | Render all ten; do not invent. |
| Board members | 11-member board as provided | Reported/awaiting confirmation | S1,S3 | About | Appointment dates require confirmation. |
| Executive management | CEO and deputies as provided | Reported/awaiting confirmation | S1,S2,S3 | About | Appointment dates/roles require confirmation. |
| CEO message | 2018 performance / 2019 plan | Historical | S1,S2,S3 | About | Label as historical CEO message. |
| Subsidiaries | OCC, OBM, Walabu, ECO, IJA | Current/profile | S1,S2,S3 | Subsidiaries/Home | Verify complete official legal names before final publish. |
| OCC certifications | Triple ISO certification as reported | Reported/profile | S1,S3 | Services/Subsidiaries | Do not claim group-wide certification. |
| ECO certification | ISO 9001:2015 as reported | Reported/profile | S1,S3 | Services/Subsidiaries | Scope/date require confirmation. |
| Contact email | `OCG2021@gmail.com` | Profile-provided | S1 | Contact/Footer/Config | Confirm official preferred mailbox before production. |
| Phone | `+251 99 434 4127` | Profile-provided | S1 | Contact | Confirm. |
| Address | Bole Michael Next to Airport Cargo, Addis Ababa | Profile-provided | S1 | Contact/Footer | Confirm. |
| Website | `www.ocg.et` | Profile-provided | S1 | Contact | Do not change deployment domain; display as company website reference. |
| Projects/news/events/tenders/vacancies | CMS/API records | Dynamic | Backend/CMS | Relevant pages | No fake records. Show professional empty states if unavailable. |

## Explicit Non-Inventions

- No fabricated ISO/company-wide certifications.
- No fabricated current revenue/workforce/backlog updates.
- No fake projects, testimonials, awards, employees, tenders, vacancies, events, or news.
- No fake subsidiary websites beyond those verified in source/profile.
