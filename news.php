<?php
$pageTitle = 'News & Updates'; $pageDescription = 'News, project milestones and updates from OCG and its subsidiaries.'; $heroTitle = 'News & Updates'; $heroEyebrow = 'From across OCG'; $heroText = 'Project milestones, corporate updates and stories connected with OCG’s work across Ethiopia.'; $heroImage = '12/ocg-board-1024x558.webp';
require __DIR__ . '/includes/header.php'; require __DIR__ . '/includes/page-hero.php';
$page = max(1, (int)($_GET['page'] ?? 1));
$params = ['limit' => 12, 'page' => $page, 'sort' => '-publishedAt'];
if (!empty($_GET['q'])) $params['q'] = substr(trim($_GET['q']), 0, 200);
if (!empty($_GET['category'])) $params['category'] = substr(trim($_GET['category']), 0, 120);
$data = ocg_api_content('news', $params);
$items = $data['items'] ?? [];
$meta = $data['meta'] ?? ['page'=>1,'pages'=>1];
?>
<main id="main-content">
<section class="section"><div class="container">
  <div class="section-heading"><div><span class="eyebrow">Latest updates</span><h2>News &amp; corporate updates</h2><p>Official OCG news, project milestones, and corporate communications are published here. This page shows only published CMS records; no sample news is fabricated.</p></div></div>
  <div class="cards-grid" style="margin-bottom:24px"><article class="service-card"><div class="service-body"><h3>Project milestones</h3><p>Updates on construction, infrastructure, and development progress when officially published.</p></div></article><article class="service-card"><div class="service-body"><h3>Corporate announcements</h3><p>Institutional news, partnerships, and group-level communications from OCG.</p></div></article><article class="service-card"><div class="service-body"><h3>Community impact</h3><p>Stories related to social, environmental, and regional development impact where verified and approved.</p></div></article></div>
  <form class="filter-bar" method="get" action="news.php">
    <label class="sr-only" for="news-search">Search news</label><input id="news-search" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Search news">
    <label class="sr-only" for="news-category">News category</label><input id="news-category" name="category" value="<?= e($_GET['category'] ?? '') ?>" placeholder="Category">
    <button class="btn" type="submit">Filter</button><a class="btn btn-outline" href="news.php">Clear</a>
  </form>
  <?php if ($items): ?><div class="news-grid"><?php foreach ($items as $item) { echo ocg_news_card($item); } ?></div>
  <?php elseif (!$data): ?>
    <div class="empty-state"><h2>No news articles published yet</h2><p>Published news and project milestones will appear here when available. No sample news items are displayed.</p></div>
  <?php else: ?><div class="news-grid"><?php foreach ($items as $item) { echo ocg_news_card($item); } ?></div><?php endif; ?>
  <?= ocg_pagination((int)$meta['page'], (int)$meta['pages'], 'news.php') ?>
</div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>