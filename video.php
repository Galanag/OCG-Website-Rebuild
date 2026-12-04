<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Videos';
$pageDescription = 'Approved OCG video resources and project highlights.';
$heroTitle = 'Videos';
$heroEyebrow = 'News & Media';
$heroText = 'Verified OCG video resources. No placeholder or unrelated videos are displayed.';
$heroImage = '12/photo_2025-12-17_14-55-02-1024x768.webp';
require __DIR__ . '/includes/header.php'; require __DIR__ . '/includes/page-hero.php';
?>
<main id="main-content">
  <section class="section"><div class="container">
    <div class="section-heading"><div><span class="eyebrow">Video library</span><h2>OCG video resources</h2><p>This section is intended for approved corporate, project, and event videos published by OCG.</p></div></div>
    <div class="cards-grid" style="margin-bottom:24px">
      <article class="service-card"><div class="service-body"><h3>Project highlights</h3><p>Construction progress, completed infrastructure, and site milestones will be shared here when approved.</p></div></article>
      <article class="service-card"><div class="service-body"><h3>Corporate communications</h3><p>Official OCG messages, institutional updates, and corporate presentations may be published here.</p></div></article>
      <article class="service-card"><div class="service-body"><h3>Events &amp; ceremonies</h3><p>Inaugurations, site visits, and public events will appear only after official media approval.</p></div></article>
    </div>
    <div class="empty-state"><h2>No public videos published yet</h2><p>When approved OCG video resources are available, they can be published here. For media enquiries, contact the OCG communications team.</p><a class="btn btn-outline" href="contact.php">Contact OCG</a></div>
  </div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
