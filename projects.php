<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Projects';
$pageDescription = 'Explore OCG’s published project register, including status, location, progress and delivery details.';
$heroTitle = 'Projects';
$heroEyebrow = 'Our project portfolio';
$heroText = 'Discover the construction, infrastructure and development projects published by Oro-Construction Group.';
$heroImage = '12/photo_2025-12-17_14-55-02-1024x768.webp';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/page-hero.php';

$page = max(1, (int)($_GET['page'] ?? 1));
$params = ['limit' => 12, 'page' => $page, 'sort' => '-publishedAt'];
$q = trim((string)($_GET['q'] ?? ''));
$status = preg_replace('/[^A-Z_]/', '', strtoupper((string)($_GET['status'] ?? '')));
$category = trim((string)($_GET['category'] ?? ''));
if ($q !== '') $params['q'] = substr($q, 0, 200);
if ($status !== '') $params['status'] = $status;
if ($category !== '') $params['category'] = substr($category, 0, 120);
$data = ocg_api_content('projects', $params);
$items = is_array($data['items'] ?? null) ? $data['items'] : [];
$meta = is_array($data['meta'] ?? null) ? $data['meta'] : ['page' => 1, 'pages' => 1, 'total' => 0];
$apiAvailable = $data !== null;
$total = (int)($meta['total'] ?? count($items));
$categories = [];
foreach ($items as $it) { $c = trim((string)($it['category'] ?? '')); if ($c !== '') $categories[$c] = $c; }
sort($categories);
?>
<main id="main-content">
<section class="section"><div class="container">
  <div class="section-heading"><div><span class="eyebrow">Project register</span><h2>Published projects</h2><p>Showing admin-managed, published project records from the live CMS/API. Draft and unpublished projects are not exposed publicly.</p></div></div>
  <form class="filter-bar" method="get" action="projects.php">
    <label class="sr-only" for="project-search">Search projects</label><input id="project-search" name="q" value="<?= e($q) ?>" placeholder="Search by title, reference or location">
    <label class="sr-only" for="project-status">Project status</label><select id="project-status" name="status"><option value="">All statuses</option><?php foreach (ocg_status_labels() as $value => $label): ?><option value="<?= e($value) ?>" <?= ($status === $value) ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select>
    <label class="sr-only" for="project-category">Project category</label><input id="project-category" name="category" value="<?= e($category) ?>" placeholder="Category" list="project-category-list">
    <datalist id="project-category-list"><?php foreach ($categories as $cat): ?><option value="<?= e($cat) ?>"></option><?php endforeach; ?></datalist>
    <button class="btn" type="submit">Apply filters</button><a class="btn btn-outline" href="projects.php">Clear</a>
  </form>
  <p class="notice-legal" style="margin-bottom:20px"><?= e((string)$total) ?> published project record<?= $total === 1 ? '' : 's' ?><?= ($q !== '' || $status !== '' || $category !== '') ? ' matching current filters' : '' ?>.</p>
  <?php if ($items): ?>
    <?= ocg_project_grid($items, 0) ?>
  <?php elseif (!$apiAvailable): ?>
    <div class="empty-state"><h2>Project records are temporarily unavailable</h2><p>The live project register could not be loaded right now. Please check back shortly or contact OCG for project information. No placeholder projects are shown.</p><a class="btn btn-outline" href="contact.php">Contact OCG</a></div>
  <?php else: ?>
    <div class="empty-state"><h2>No published projects match the current filters</h2><p>Try clearing filters or checking back after new project records are published.</p><a class="btn btn-outline" href="projects.php">Clear filters</a></div>
  <?php endif; ?>
  <?= ocg_pagination((int)$meta['page'], (int)$meta['pages'], 'projects.php') ?>
</div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>