<?php
// Reusable public-site presentation components.

function ocg_status_class(string $status): string {
    $classes = [
        'ONGOING' => 'status-pill status-pill-olive',
        'STARTED' => 'status-pill status-pill-olive',
        'COMPLETED' => 'status-pill status-pill-dark',
        'PROPOSED' => 'status-pill status-pill-red',
        'PLANNING' => 'status-pill status-pill-olive',
        'TENDERING' => 'status-pill status-pill-olive',
        'AWARDED' => 'status-pill status-pill-olive',
        'ON_HOLD' => 'status-pill status-pill-red',
        'CANCELLED' => 'status-pill status-pill-red',
        'OPEN' => 'status-pill status-pill-olive',
        'CLOSED' => 'status-pill status-pill-red',
        'UPCOMING' => 'status-pill status-pill-olive',
    ];
    return $classes[$status] ?? 'status-pill';
}

function ocg_progress_bar(float|int $progress): string {
    $value = max(0, min(100, (int) $progress));
    return '<div class="status-progress-wrap"><div class="status-progress"><span style="width:' . $value . '%"></span></div><span class="status-progress-label">' . $value . '% complete</span></div>';
}

function ocg_project_card(array $project): string {
    $slug = (string)($project['slug'] ?? '');
    $title = (string)($project['title'] ?? 'Project');
    $status = (string)($project['status'] ?? 'PROPOSED');
    $image = ocg_project_image($project);
    $progress = max(0, min(100, (int)($project['progress'] ?? 0)));
    $href = 'project-detail.php?slug=' . rawurlencode($slug);
    return '<article class="project-card">'
        . '<a class="project-card-image" href="' . e($href) . '" aria-label="View project: ' . e($title) . '">'
        . '<img src="' . e($image) . '" alt="' . e($title) . '" loading="lazy" width="1200" height="750">'
        . '<span class="' . ocg_status_class($status) . '">' . e(ocg_status_label($status)) . '</span>'
        . '</a>'
        . '<div class="project-card-body"><span>' . e($project['category'] ?? 'Project') . '</span><h3><a href="' . e($href) . '">' . e($title) . '</a></h3>'
        . '<p>' . e(ocg_excerpt($project['shortDescription'] ?? $project['description'] ?? '', 145)) . '</p>'
        . ocg_progress_bar($progress)
        . '<div class="project-card-footer"><span><strong>' . e($project['location'] ?? 'Ethiopia') . '</strong><small>Updated ' . e(ocg_format_date($project['updatedAt'] ?? $project['publishedAt'] ?? null)) . '</small></span><a class="text-link" href="' . e($href) . '">View details <span aria-hidden="true">↗</span></a></div>'
        . '</div></article>';
}

function ocg_page_nav(array $items): string {
    if (count($items) < 2) {
        return '';
    }
    $links = '';
    foreach ($items as $id => $label) {
        $links .= '<a class="page-nav-link" href="#' . e($id) . '" data-section-link="' . e($id) . '">' . e($label) . '</a>';
    }
    return '<nav class="page-section-nav" aria-label="On this page"><span class="page-nav-label">On this page</span>' . $links . '</nav>';
}

function ocg_profile_initials(string $name): string {
    $parts = preg_split('/\s+/u', trim($name)) ?: [];
    $parts = array_values(array_filter($parts, static fn($p) => $p !== '' && !in_array(mb_strtolower($p), ['dr.','dr','eng.','eng','res.','res','amb.','amb','com.','com','mr.','mr','ms.','ms','miss.'], true)));
    $initials = '';
    foreach (array_slice($parts, 0, 2) as $part) {
        $initials .= mb_strtoupper(mb_substr($part, 0, 1));
    }
    return $initials !== '' ? $initials : 'OCG';
}

function ocg_leadership_portrait(array $person, string $class = ''): string {
    $name = (string)($person['name'] ?? 'OCG Leader');
    $role = (string)($person['role'] ?? '');
    $portrait = trim((string)($person['portrait'] ?? ''));
    $initials = ocg_profile_initials($name);
    $alt = $portrait !== '' ? $name . ' portrait' : $name . ' photo pending confirmation';
    $note = (string)($person['portrait_note'] ?? '');
    $img = $portrait !== ''
        ? '<img src="' . e(base_url() . '/' . ltrim($portrait, '/')) . '" alt="' . e($alt) . '" loading="lazy" width="640" height="800">'
        : '<div class="leader-avatar-fallback" aria-hidden="true"><span>' . e($initials) . '</span></div><span class="sr-only">' . e($alt) . '</span>';
    $badge = $portrait === '' ? '<span class="leader-photo-badge">Photo pending confirmation</span>' : '';
    return '<div class="leader-photo ' . e($class) . '" data-portrait-note="' . e($note) . '">' . $img . $badge . '</div>';
}

function ocg_leadership_card(array $person, string $group, bool $featured = false): string {
    $id = (string)($person['id'] ?? '');
    $name = (string)($person['name'] ?? '');
    $role = (string)($person['role'] ?? '');
    $bio = (string)($person['bio'] ?? '');
    $verification = (string)($person['verification'] ?? '');
    $featuredClass = $featured ? ' is-featured' : '';
    return '<article class="leader-profile-card' . $featuredClass . '" data-leader-card data-leader-id="' . e($id) . '" data-group="' . e($group) . '">'
        . '<div class="leader-card-inner">'
        . ocg_leadership_portrait($person, $featured ? 'leader-photo-featured' : '')
        . '<div class="leader-card-body">'
        . '<p class="leader-card-group">' . e($group) . '</p>'
        . '<h3 class="leader-card-name">' . e($name) . '</h3>'
        . '<p class="leader-card-role">' . e($role) . '</p>'
        . ($bio !== '' ? '<p class="leader-card-bio">' . e(ocg_excerpt($bio, 140)) . '</p>' : '')
        . '<div class="leader-card-actions">'
        . '<button type="button" class="btn btn-outline btn-small leader-profile-btn" data-leader-open="' . e($id) . '">View profile</button>'
        . ($verification !== '' ? '<span class="leader-verify-chip">Confirmation required</span>' : '')
        . '</div>'
        . '</div></div></article>';
}

function ocg_board_card(array $person): string {
    $id = (string)($person['id'] ?? '');
    $name = (string)($person['name'] ?? '');
    $role = (string)($person['role'] ?? '');
    $bio = (string)($person['bio'] ?? '');
    $type = (string)($person['type'] ?? 'member');
    return '<article class="board-profile-card board-profile-card-' . e($type) . '" data-leader-card data-leader-id="' . e($id) . '" data-group="Board of Directors">'
        . '<div class="leader-card-inner">'
        . ocg_leadership_portrait($person)
        . '<div class="leader-card-body">'
        . '<p class="leader-card-group">Board of Directors</p>'
        . '<h3 class="leader-card-name">' . e($name) . '</h3>'
        . '<p class="leader-card-role">' . e($role) . '</p>'
        . ($bio !== '' ? '<p class="leader-card-bio">' . e(ocg_excerpt($bio, 120)) . '</p>' : '')
        . '<div class="leader-card-actions"><button type="button" class="btn btn-outline btn-small leader-profile-btn" data-leader-open="' . e($id) . '">View profile</button></div>'
        . '</div></div></article>';
}

function ocg_status_labels(): array {
    return [
        'PROPOSED' => 'Proposed', 'PLANNING' => 'Planning', 'TENDERING' => 'Tendering',
        'AWARDED' => 'Awarded', 'STARTED' => 'Started', 'ONGOING' => 'Ongoing',
        'ON_HOLD' => 'On Hold', 'COMPLETED' => 'Completed', 'CANCELLED' => 'Cancelled',
    ];
}

function ocg_announcement_categories(): array {
    return [
        'JOB_VACANCY' => 'Job Vacancies', 'BID_TENDER' => 'Bids & Tenders',
        'PROCUREMENT_NOTICE' => 'Procurement Notices', 'EXPRESSION_OF_INTEREST' => 'Expressions of Interest',
        'CONTRACT_AWARD' => 'Contract Awards', 'GENERAL_NOTICE' => 'General Notices',
        'TRAINING' => 'Training Opportunities', 'OTHER' => 'Other Announcements',
    ];
}

function ocg_project_grid(array $projects, int $limit = 0, string $empty = 'No projects have been published yet.'): string {
    if ($limit > 0) {
        $projects = array_slice($projects, 0, $limit);
    }
    if (!$projects) {
        return '<div class="empty-state"><h2>' . e($empty) . '</h2></div>';
    }
    return '<div class="project-grid">' . implode('', array_map('ocg_project_card', $projects)) . '</div>';
}

function ocg_announcement_card(array $announcement): string {
    $state = $announcement['state'] ?? 'OPEN';
    $deadline = $announcement['submissionDeadline'] ?? $announcement['deadline'] ?? null;
    return '<article class="notice">'
        . '<div class="notice-topline"><span class="' . ocg_status_class($state) . '">' . e(ocg_status_label($state)) . '</span><span>' . e(ocg_status_label($announcement['category'] ?? 'GENERAL_NOTICE')) . '</span></div>'
        . '<h3>' . e($announcement['title'] ?? 'Announcement') . '</h3>'
        . '<p>' . e(ocg_excerpt($announcement['summary'] ?? $announcement['content'] ?? '', 170)) . '</p>'
        . '<div class="notice-meta">'
        . ($announcement['reference'] ? '<span>Ref. ' . e($announcement['reference']) . '</span>' : '')
        . ($deadline ? '<span>Deadline: ' . e(ocg_format_date($deadline)) . '</span>' : '')
        . '</div>'
        . '<div class="notice-bottom"><a class="text-link" href="announcement-detail.php?slug=' . e(rawurlencode($announcement['slug'] ?? '')) . '">View notice <span aria-hidden="true">→</span></a>'
        . (!empty($announcement['externalApplicationUrl']) ? '<a class="text-link" href="' . e($announcement['externalApplicationUrl']) . '" target="_blank" rel="noopener">Apply externally ↗</a>' : '')
        . '</div></article>';
}

function ocg_news_card(array $article): string {
    $image = ocg_media_url($article['featuredImage'] ?? null);
    return '<article class="article-card">'
        . ($image ? '<img src="' . e($image) . '" alt="' . e($article['title'] ?? '') . '" loading="lazy">' : '')
        . '<span>' . e($article['category'] ?? 'News') . '</span>'
        . '<h3>' . e($article['title'] ?? 'News article') . '</h3>'
        . '<p>' . e(ocg_excerpt($article['summary'] ?? $article['content'] ?? '', 140)) . '</p>'
        . '<a class="text-link" href="news-detail.php?slug=' . e(rawurlencode($article['slug'] ?? '')) . '">Read more <span aria-hidden="true">→</span></a></article>';
}

function ocg_event_card(array $event): string {
    $image = ocg_media_url($event['eventImage'] ?? null);
    return '<article class="news-card">'
        . '<div class="news-card-head"><span>' . e($event['category'] ?? 'Event') . '</span><span>' . e(ocg_format_date($event['startsAt'] ?? null)) . '</span></div>'
        . '<h3>' . e($event['title'] ?? 'Event') . '</h3>'
        . '<p>' . e(ocg_excerpt($event['description'] ?? '', 145)) . '</p>'
        . '<a class="text-link" href="event-detail.php?slug=' . e(rawurlencode($event['slug'] ?? '')) . '">Event details <span aria-hidden="true">→</span></a>'
        . ($image ? '<div style="margin-top:12px"><img src="' . e($image) . '" alt="' . e($event['title'] ?? '') . '" loading="lazy"></div>' : '')
        . '</article>';
}

function ocg_pagination(int $page, int $pages, string $resource): string {
    if ($pages <= 1) {
        return '';
    }
    $links = '';
    for ($index = 1; $index <= $pages; $index++) {
        $query = $_GET;
        $query['page'] = $index;
        $url = $resource . '?' . http_build_query($query);
        $links .= '<a class="tab ' . ($index === $page ? 'active' : '') . '" href="' . e($url) . '">' . $index . '</a>';
    }
    return '<nav class="tabs" aria-label="Pagination" style="margin-top:18px">' . $links . '</nav>';
}