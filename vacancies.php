<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Vacancies';
$pageDescription = 'Official OCG career opportunities and vacancy notices.';
$heroTitle = 'Vacancies';
$heroEyebrow = 'Opportunities';
$heroText = 'Official OCG career opportunities. No fictional vacancies are displayed.';
$heroImage = '12/6.1-8.webp';
require __DIR__ . '/includes/header.php'; require __DIR__ . '/includes/page-hero.php';
$page = max(1, (int)($_GET['page'] ?? 1));
$params = ['limit' => 12, 'page' => $page, 'sort' => '-publishedAt', 'kind' => 'vacancy'];
if (!empty($_GET['q'])) $params['q'] = substr(trim($_GET['q']), 0, 200);
if (!empty($_GET['state'])) $params['state'] = preg_replace('/[^A-Z_]/', '', strtoupper($_GET['state']));
$data = ocg_api_content('announcements', $params);
$items = $data['items'] ?? [];
$meta = $data['meta'] ?? ['page' => 1, 'pages' => 1];
?>
<main id="main-content">
<section class="section"><div class="container">
  <div class="section-heading"><div><span class="eyebrow">Careers</span><h2>Vacancies</h2><p>This section publishes official OCG career opportunities. Applicants should rely only on notices published through official OCG channels.</p></div></div>
  <div class="cards-grid" style="margin-bottom:24px">
    <article class="service-card"><div class="service-body"><h3>How to apply</h3><p>Open a vacancy notice, review required qualifications and deadlines, and follow the application instructions provided in the official posting.</p></div></article>
    <article class="service-card"><div class="service-body"><h3>Fraud warning</h3><p>OCG does not publish fake vacancies. Verify any job posting against this official website or official OCG communication channels.</p></div></article>
  </div>
  <form class="filter-bar" method="get" action="vacancies.php"><label class="sr-only" for="notice-search">Search vacancies</label><input id="notice-search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search notices"><label class="sr-only" for="notice-state">State</label><select id="notice-state" name="state"><option value="">All states</option><?php foreach (['OPEN'=>'Open','CLOSED'=>'Closed','UPCOMING'=>'Upcoming'] as $value => $label): ?><option value="<?= e($value) ?>" <?= (($_GET['state'] ?? '') === $value) ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select><button class="btn" type="submit">Filter</button><a class="btn btn-outline" href="vacancies.php">Clear</a></form>
  <?php if ($items): ?><div class="notice-grid"><?php foreach ($items as $item) { echo ocg_announcement_card($item); } ?></div>
  <?php elseif (!$data): ?><div class="empty-state"><h2>Vacancies are temporarily unavailable</h2><p>The live notice feed could not be loaded. Please check back later or contact OCG directly. No placeholder notices are shown.</p><a class="btn btn-outline" href="contact.php">Contact OCG</a></div>
  <?php else: ?><div class="empty-state"><h2>No vacancies are currently published</h2><p>Please check back later for official career opportunities.</p><a class="btn btn-outline" href="contact.php">Contact OCG</a></div><?php endif; ?>
  <?= ocg_pagination((int)$meta['page'], (int)$meta['pages'], 'vacancies.php') ?>
</div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
