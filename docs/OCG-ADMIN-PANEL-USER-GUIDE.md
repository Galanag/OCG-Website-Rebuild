# OCG Admin Panel — User Guide

Version 2.0 · ORO-CONSTRUCTION GROUP

---

## Table of Contents

1. [Getting Started](#1-getting-started)
2. [Dashboard Overview](#2-dashboard-overview)
3. [Navigation & Layout](#3-navigation--layout)
4. [Managing Projects](#4-managing-projects)
5. [Managing Announcements](#5-managing-announcements)
6. [Managing News](#6-managing-news)
7. [Managing Events](#7-managing-events)
8. [Media Library](#8-media-library)
9. [Company Content](#9-company-content)
10. [Submissions](#10-submissions)
11. [Users & Roles](#11-users--roles)
12. [Site Settings](#12-site-settings)
13. [Audit Log](#13-audit-log)
14. [Account Settings](#14-account-settings)
15. [Keyboard Shortcuts](#15-keyboard-shortcuts)
16. [Troubleshooting](#16-troubleshooting)

---

## 1. Getting Started

### 1.1 Accessing the Admin Panel

1. Open your browser and navigate to the admin URL (e.g., `https://ocg.example.com/admin/`)
2. Enter your **email** and **password**
3. Click **Sign in securely**

### 1.2 First Login / Password Reset

- **First-time users**: You will receive a temporary password from your administrator. On first sign-in, you **must** change it to a new password (minimum 12 characters).
- **Forgot password**: Click "Forgot password?" on the login page, enter your email, and follow the reset link sent to your inbox.
- **Mandatory password change**: If your account requires a password change, you will be redirected to the change-password screen immediately after login.

### 1.3 Session Security

- Sessions expire after inactivity (configured server-side)
- Changing your password revokes all other active sessions
- Always sign out on shared devices

---

## 2. Dashboard Overview

The Dashboard provides a live snapshot of OCG's public information and editorial workflow.

### 2.1 Stat Cards (Top Row)

| Card | Description |
|------|-------------|
| **Total Projects** | All projects in the register (accent highlight) |
| **Ongoing Projects** | Started + Planning counts |
| **Active Vacancies** | Open job vacancies + open tenders |
| **Published News** | Live news articles + draft count |
| **Completed Projects** | Delivery milestones |
| **Upcoming Events** | Published and scheduled events |
| **Media Assets** | Images and documents in library |
| **Pending Submissions** | Contact enquiries awaiting review |

### 2.2 Visualizations

- **Project Pipeline** — Horizontal bar chart showing distribution across 8 statuses (Proposed → On Hold). "Ongoing" highlighted in gold.
- **Announcement Mix** — Bar chart of published notices by category (Vacancies, Tenders, Procurement, General, Training).
- **Recent Activity** — Latest administrative actions from the audit log (action, user, timestamp).
- **Recent Submissions** — Latest contact, partnership, and feedback submissions.

### 2.3 Quick Actions

Permission-aware buttons for common tasks:
- **New Project** — Create a project record
- **New Announcement** — Vacancy, tender, or notice
- **New News Article** — Publish a company update
- **Review Drafts** — Open the project register
- **Upload Media** — Add images/documents to library

---

## 3. Navigation & Layout

### 3.1 Sidebar (Desktop)

Fixed left sidebar (272px) with collapsible sections:

| Section | Items |
|---------|-------|
| **Overview** | Dashboard, Company Content |
| **Content** | Projects, Announcements, News, Events, Media Library |
| **Administration** | Submissions, Users, Roles, Audit Log, Site Settings |
| **Account** | Account Settings |

**Active page** — Gold left border + subtle gradient background.

### 3.2 Mobile Navigation (< 760px)

- Hamburger menu (☰) in top bar opens off-canvas drawer
- Close with × button or tap outside
- Search hidden (space constraint)
- Profile shows avatar only

### 3.4 Top Bar

| Element | Function |
|---------|----------|
| Page Title | Current section name |
| Global Search | Search current section (desktop only) |
| Notification Bell | Shortcut to Audit Log |
| Profile Menu | Your name, role, link to Account Settings |

---

## 4. Managing Projects

### 4.1 Project List

**Features**:
- Search by title, reference, category
- Filter by Status (8 options)
- Sort by any column (click header)
- Pagination (20 per page)
- Inline Status dropdown — changes saved immediately
- Actions: Preview (public page), Edit, Publish/Unpublish, Delete

**Status Values**:
| Status | Meaning |
|--------|---------|
| Proposed | Initial concept |
| Planning | Design & approvals |
| Tendering | Out for bids |
| Awarded | Contract signed |
| Started | Construction begun |
| Ongoing | Active execution |
| On Hold | Paused |
| Completed | Delivered |
| Cancelled | Terminated |

### 4.2 Creating a Project

Click **New Project** → Complete the 7 sections:

1. **Basic Information**
   - *Title* (required) — Project name
   - *Reference* — Unique code (e.g., `PRJ-2024-001`)
   - *Slug* — URL fragment (auto-generated from title if blank)
   - *Short Description* — Card/summary text
   - *Description* — Full rich text for public detail page

2. **Project Details**
   - Category, Construction Sector, Location, Region, Country
   - Latitude / Longitude (for maps)

3. **Client and Contractor**
   - Client, Contractor, Consultant, Project Manager

4. **Financial Information**
   - Contract Value, Currency (ISO 4217, default ETB)
   - Funding Source, Contract Type, Financial Progress (%)

5. **Timeline and Progress**
   - Start Date, Planned Completion, Actual Completion
   - Progress (0–100%), Status dropdown

6. **Images and Attachments**
   - **Cover Image** — Select from Media Library
   - **Gallery Photos** — Multi-file upload (appends to existing)
   - **Supporting Documents** — PDFs, DWGs, etc.

7. **Publishing**
   - Featured (homepage carousel)
   - Published (visible on public site)

### 4.3 Editing a Project

- Click **Edit** on any row
- All fields pre-filled; gallery/images show current selections
- **Save Draft** — Saves without publishing
- **Publish** — Saves + sets `published = true`
- **Save Changes** — Saves current state

### 4.4 Gallery Management

- New uploads **append** to existing gallery (never replace)
- To remove images: Edit project → Gallery section → remove media IDs via API (UI coming in future release)
- Cover image is a single Media Library selection

### 4.5 Attachments

- Separate from gallery (documents, plans, contracts)
- Managed via dedicated endpoint
- Multiple files per project

---

## 5. Managing Announcements

Announcements cover vacancies, tenders, procurement notices, and general notices.

### 5.1 List View

- Search, filter by Category (7 types), paginate
- Columns: Title, Category, Deadline, State, Publication
- State badges: Open (green), Upcoming (gold), Closed (red)
- Actions: Preview, Edit, Publish/Unpublish, Delete

### 5.2 Category-Aware Form

**All Categories**: Title, Slug, Reference, Category (required), Summary, Content, Application Instructions, External URL, Deadline, Scheduled Publication, Featured, Published.

**Job Vacancy** (conditional):
- Position Title (required), Department, Vacancy Count, Employment Type, Duty Station, Salary Range, Required Qualifications, Experience Requirements, Responsibilities

**Bid Tender** (conditional):
- Tender Reference, Tender Title, Procurement Category, Tender Value, Currency, Eligibility Requirements, Scope of Work, Submission Location, Bid Opening Info, Submission Instructions, Contact Person, Contact Information

**Deadlines**: General Deadline, Scheduled Publication, Submission Deadline, Opening Date

**Documents**: Application Instructions, External URL, Submission Instructions, Bid Opening Info, Contact Info, Attachment Files (multi-upload)

**Tip**: Category dropdown shows/hides conditional sections instantly. Required fields enforced per category.

---

## 6. Managing News

### 6.1 List View

- Search, paginate
- Columns: Article, Category, Tags (chips), Publication, Updated
- Tags displayed as chips (max 3 shown in table)
- Actions: Preview, Edit, Publish/Unpublish, Delete

### 6.2 Form Sections

1. **Basic Information** — Title, Slug, Category, Summary, Content, Tags (comma-separated)
2. **Images** — Featured Image (Media Library), Social Sharing Image, Gallery Images (multi-upload)
3. **SEO and Author** — Author Name, SEO Title, SEO Description
4. **Publishing** — Scheduled Publication, Featured, Published

**Tags**: Enter comma-separated (e.g., `construction, infrastructure, sustainability`). Stored as JSON array.

---

## 7. Managing Events

### 7.1 List View

- Search, filter by Status (Upcoming/Ongoing/Completed/Cancelled)
- Columns: Event, When, Status, Publication
- Status badges: Upcoming (green), Ongoing (green), Completed (gray), Cancelled (red)

### 7.2 Form Sections

1. **Basic Information** — Title, Slug, Category, Description
2. **Schedule** — Starts At, Ends At, Status dropdown
3. **Location and Registration** — Physical Location, Online Meeting URL, Registration URL, Event Image
4. **Organizer** — Organizer name, Contact Information
5. **Publishing** — Featured, Published

---

## 8. Media Library

Central repository for all images and documents.

### 8.1 Upload

1. Click **Upload media** (top right)
2. Select file (images, PDF, Word, Excel)
3. Choose **Visibility**: Public (default) or Private
4. Add **Alt text** (images) and **Description** (internal notes)
5. Click **Upload file**

### 8.2 Grid View

- 4-column responsive grid (thumbnails for images, file-type badges for documents)
- Hover for zoom effect
- Shows: filename, MIME type, size (KB), visibility
- Inline edit: Alt text + Description → Save details
- Download button (with `?download=1` for forced download)
- Delete (only if not referenced by content)

### 8.3 Storage Rules (Reference)

| Rule | Description |
|------|-------------|
| Content-based validation | MIME signatures checked before storage |
| Random filenames | Uploads cannot overwrite existing files |
| Private document protection | Private files require authenticated download |

### 8.4 Reusing Media

- In Project/News/Announcement forms: **Cover/Featured Image** dropdown lists all Media Library images
- Gallery/attachment uploads create new MediaAssets and link them
- Same asset can be reused across multiple records

---

## 9. Company Content

Manage editable page sections for the public website (Home, About, Services, Subsidiaries, Financial, etc.).

### 9.1 Page Selector

Enter a **Page Key** (e.g., `home`, `about`, `services`, `subsidiaries`, `financial`) → **Load page**

### 9.2 Sections Table

Lists all sections for that page: Section Key, Title, Sort Order, Published status.

### 9.3 Section Form

- **Page Key** — Must match page selector
- **Section Key** — Unique within page (e.g., `hero`, `values`, `leadership`)
- **Title** — Display heading
- **Content** — Rich text (sanitized on render)
- **Metadata JSON** — Structured data for components
- **Sort Order** — Display order (integer)
- **Image ID** — Optional Media Library reference
- **Published** — Toggle visibility

---

## 10. Submissions

Review public form submissions.

### 10.1 Tabs

- **Contact** — General enquiries from contact form
- **Partnership** — Partnership proposals
- **Feedback** — Website feedback surveys

### 10.2 Table

Columns: From (name + email), Subject/Organization, Message preview, Received, Status dropdown

### 10.3 Status Workflow

| Status | Meaning |
|--------|---------|
| New | Just received |
| In Progress | Being handled |
| Resolved | Completed |
| Archived | Closed, hidden from default view |

**Update**: Change dropdown → instantly saved via PATCH.

---

## 11. Users & Roles

### 11.1 Users

**List**: Name, Email, Roles (badges), Status (Active/Suspended/Invited), Last Login, Actions (Reset Password, Delete)

**Create User**:
1. Click **Create a user** (Roles tab)
2. Fill: Name, Email, Temporary Password (≥12 chars), Roles (multi-select)
3. **Create user** — User receives temp password, must change on first login

**Reset Password**: Generates new temporary password; user must change on next sign-in.

### 11.2 Roles

**List**: Role Name, Description, Permissions (chips), User Count

**Create Role**:
1. Role Name: UPPER_SNAKE_CASE (e.g., `CONTENT_EDITOR`)
2. Description
3. Permissions: Checkbox grid of 10 system permissions:
   - `content:read`, `content:write`, `content:publish`, `content:delete`
   - `submissions:read`
   - `media:write`
   - `users:manage`, `roles:manage`
   - `settings:manage`
   - `audit:read`

---

## 12. Site Settings

Key/value JSON configuration store.

**Save a Setting**:
- Key: e.g., `site.name`, `site.contactEmail`, `site.social`
- Value: Valid JSON (e.g., `{"enabled": true, "phone": "+251 11 123 4567"}`)
- **Save setting** → appears in Current Settings table

**Current Settings**: List with key, pretty-printed JSON value, last updated.

---

## 13. Audit Log

Immutable record of administrative actions.

**Columns**: When, Action, User, Entity (type + ID), Metadata (JSON)

**Search**: Filter by action, user email, or entity.

**Note**: Passwords, tokens, and sensitive data are never logged.

---

## 14. Account Settings

### 14.1 Profile

Shows your name, email, initials avatar, and assigned roles.

### 14.2 Change Password

1. Enter **Current password**
2. Enter **New password** (minimum 12 characters)
3. **Update password** — All other sessions revoked; sign in again

**Mandatory Change**: If your account was created with a temporary password, you'll be forced to change it before accessing any admin section.

---

## 15. Keyboard Shortcuts

| Shortcut | Action |
|----------|--------|
| `Tab` / `Shift+Tab` | Navigate focusable elements |
| `Enter` / `Space` | Activate buttons, links |
| `Escape` | Close modals, dropdowns, sidebar (mobile) |
| `Alt+D` | Focus Dashboard (when sidebar open) |
| `Alt+P` | Focus Projects |
| `Alt+M` | Focus Media Library |
| `Ctrl+K` | Focus global search (desktop) |

---

## 16. Troubleshooting

| Issue | Resolution |
|-------|------------|
| **"Access restricted"** | Your role lacks `content:read` permission. Contact an administrator. |
| **Form won't submit** | Check for red field errors; required fields marked with * |
| **Image not appearing** | Ensure Media Asset is Public visibility; Private assets require auth |
| **Gallery not updating** | Gallery uploads append; existing images preserved. Check Media Library for uploads. |
| **"Record could not be saved"** | Check form error banner for details (field-level messages appear below invalid fields) |
| **Session expired** | Sign in again; unsaved form data is warned before page unload |
| **Password reset email not received** | Check spam folder; contact admin if not delivered in 10 minutes |
| **Mobile sidebar won't close** | Tap overlay backdrop or × button |
| **Table horizontal scroll** | Swipe left/right on mobile; desktop uses scrollbar |

---

## Appendix: Permission Matrix

| Module | content:read | content:write | content:publish | content:delete | media:write |
|--------|:------------:|:-------------:|:---------------:|:--------------:|:-----------:|
| Dashboard | ✓ | | | | |
| Projects | ✓ | ✓ | ✓ | ✓ | |
| Announcements | ✓ | ✓ | ✓ | ✓ | |
| News | ✓ | ✓ | ✓ | ✓ | |
| Events | ✓ | ✓ | ✓ | ✓ | |
| Media Library | ✓ | | | | ✓ |
| Company Content | ✓ | ✓ | ✓ | ✓ | |
| Submissions | | | | | |
| Users | | | | | |
| Roles | | | | | |
| Settings | | | | | |
| Audit Log | | | | | |

| Module | submissions:read | users:manage | roles:manage | settings:manage | audit:read |
|--------|:----------------:|:------------:|:------------:|:---------------:|:----------:|
| Submissions | ✓ | | | | |
| Users | | ✓ | | | |
| Roles | | | ✓ | | |
| Settings | | | | ✓ | |
| Audit Log | | | | | ✓ |

---

*Document version 2.0 · Last updated: November 2026 · ORO-CONSTRUCTION GROUP*