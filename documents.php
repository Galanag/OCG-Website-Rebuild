<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Documents';
$pageDescription = 'Approved public OCG documents and resources.';
$heroTitle = 'Documents';
$heroEyebrow = 'News & Media';
$heroText = 'Public OCG documents and resources. Private files are never exposed.';
$heroImage = '12/6.1-8.webp';
require __DIR__ . '/includes/header.php'; require __DIR__ . '/includes/page-hero.php';
?>
<main id="main-content">
  <section class="section"><div class="container">
    <div class="section-heading"><div><span class="eyebrow">Public resources</span><h2>Documents &amp; downloads</h2><p>Only approved public documents are listed. Publication date, type and description are shown when available.</p></div></div>
    <div class="cards-grid" style="margin-bottom:24px">
      <article class="service-card"><div class="service-body"><h3>Company profiles &amp; brochures</h3><p>Approved corporate profiles, capability statements, and public brochures will be published here when available.</p></div></article>
      <article class="service-card"><div class="service-body"><h3>Policies &amp; reports</h3><p>Public policies, annual reports, and governance documents may appear here only after official approval.</p></div></article>
      <article class="service-card"><div class="service-body"><h3>Notices &amp; forms</h3><p>Official public notices, procurement documents, or forms will be listed with clear publication dates and access instructions.</p></div></article>
    </div>
    <div class="empty-state"><h2>No public documents published yet</h2><p>Approved reports, brochures, policies, or public notices will appear here after publication through the CMS. Contact OCG for a specific public document.</p><a class="btn btn-outline" href="contact.php">Request information</a></div>
  </div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
