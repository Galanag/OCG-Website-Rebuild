<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Bids & Tenders';
$pageDescription = 'Official OCG procurement opportunities, bids, and tender notices.';
$heroTitle = 'Bids & Tenders';
$heroEyebrow = 'Opportunities';
$heroText = 'Official OCG procurement opportunities and tender notices. No fictional tenders are displayed.';
$heroImage = '12/6.1-8.webp';
require __DIR__ . '/includes/header.php'; require __DIR__ . '/includes/page-hero.php';
$page = max(1, (int)($_GET['page'] ?? 1));
$params = ['limit' => 12, 'page' => $page, 'sort' => '-publishedAt', 'kind' => 'tender'];
if (!empty($_GET['q'])) $params['q'] = substr(trim($_GET['q']), 0, 200);
if (!empty($_GET['state'])) $params['state'] = preg_replace('/[^A-Z_]/', '', strtoupper($_GET['state']));
$data = ocg_api_content('announcements', $params);
$items = $data['items'] ?? [];
$meta = $data['meta'] ?? ['page' => 1, 'pages' => 1];
?>
<main id="main-content">
<section class="section"><div class="container">
  <div class="section-heading"><div><span class="eyebrow">Procurement</span><h2>Bids &amp; Tenders</h2><p>This section publishes official OCG procurement opportunities. Interested bidders should review each notice carefully for eligibility, scope, deadlines, and submission instructions.</p></div></div>
  <div class="cards-grid" style="margin-bottom:24px">
    <article class="service-card"><div class="service-body"><h3>How to use this page</h3><p>Check open notices, confirm deadlines, download attachments where provided, and follow the submission instructions in the official notice.</p></div></article>
    <article class="service-card"><div class="service-body"><h3>Bid integrity</h3><p>OCG publishes only official notices. If a notice appears unclear, contact OCG through the official contact channels before submitting.</p></div></article>
  </div>
  <form class="filter-bar" method="get" action="tenders.php"><label class="sr-only" for="notice-search">Search tenders</label><input id="notice-search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search notices"><label class="sr-only" for="notice-state">State</label><select id="notice-state" name="state"><option value="">All states</option><?php foreach (['OPEN'=>'Open','CLOSED'=>'Closed','UPCOMING'=>'Upcoming'] as $value => $label): ?><option value="<?= e($value) ?>" <?= (($_GET['state'] ?? '') === $value) ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?></select><button class="btn" type="submit">Filter</button><a class="btn btn-outline" href="tenders.php">Clear</a></form>
  <?php if ($items): ?><div class="notice-grid"><?php foreach ($items as $item) { echo ocg_announcement_card($item); } ?></div>
  <?php elseif (!$data): ?><div class="empty-state"><h2>Tenders are temporarily unavailable</h2><p>The live notice feed could not be loaded. Please check back later or contact OCG directly. No placeholder notices are shown.</p><a class="btn btn-outline" href="contact.php">Contact OCG</a></div>
  <?php else: ?><div class="empty-state"><h2>No tenders or procurement notices are currently published</h2><p>Please check back later for official updates. For procurement enquiries, use the official contact page.</p><a class="btn btn-outline" href="contact.php">Contact OCG</a></div><?php endif; ?>
  <?= ocg_pagination((int)$meta['page'], (int)$meta['pages'], 'tenders.php') ?>
</div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
