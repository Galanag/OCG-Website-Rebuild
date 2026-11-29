<?php
http_response_code(404);
$pageTitle = 'Page not found';
$pageDescription = 'The page you requested could not be found on the OCG website.';
$heroTitle = 'Page not found';
$heroEyebrow = '404 · Not found';
$heroText = 'The page may have moved, been renamed, or is temporarily unavailable. Use the links below to continue exploring OCG.';
$heroImage = '12/walmal-1024x576.webp';
require __DIR__ . '/includes/header.php'; require __DIR__ . '/includes/page-hero.php';
?>
<main id="main-content">
  <section class="section"><div class="container">
    <div class="section-heading"><div><span class="eyebrow">Continue exploring</span><h2>Useful links</h2><p>You can return to the homepage or visit a main OCG section.</p></div></div>
    <div class="cards-grid">
      <article class="service-card"><div class="service-body"><h3>About OCG</h3><p>Company profile, vision, mission, values and leadership.</p><a class="text-link" href="about.php">Go to About <span aria-hidden="true">→</span></a></div></article>
      <article class="service-card"><div class="service-body"><h3>Services &amp; Projects</h3><p>Construction, engineering, infrastructure and project records.</p><a class="text-link" href="services-projects.php">View services <span aria-hidden="true">→</span></a></div></article>
      <article class="service-card"><div class="service-body"><h3>Contact OCG</h3><p>Reach the OCG team for enquiries, partnerships or information.</p><a class="text-link" href="contact.php">Contact us <span aria-hidden="true">→</span></a></div></article>
    </div>
    <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap"><a class="btn" href="index.php">Return home <span aria-hidden="true">→</span></a><a class="btn btn-outline" href="projects.php">Project register</a></div>
  </div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
