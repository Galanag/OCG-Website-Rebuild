<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Services';
$pageDescription = 'OCG services across building construction, infrastructure, engineering, real estate, hospitality, and water/environmental projects.';
$heroTitle = 'Our Services';
$heroEyebrow = 'What we do';
$heroText = 'Integrated construction, engineering, infrastructure, real estate and hospitality capabilities delivered through OCG and its specialized subsidiaries.';
$heroImage = '12/photo_2025-12-17_14-55-02-1024x768.webp';
require __DIR__ . '/includes/header.php'; require __DIR__ . '/includes/page-hero.php';
?>
<main id="main-content">
  <section class="section"><div class="container">
    <div class="section-heading"><div><span class="eyebrow">Service categories</span><h2>Comprehensive capabilities across the built environment.</h2><p>OCG delivers services through its five specialized subsidiaries. Service assignments below reflect source-profile capability areas; specific subsidiary responsibility for a given contract should be confirmed per project.</p></div><a class="text-link" href="projects.php">View projects <span aria-hidden="true">→</span></a></div>
    <div class="cards-grid">
      <article class="service-card"><div class="service-body"><span class="service-no">01</span><h3>Infrastructure Construction</h3><p>Airports, highways, bridges, dams, power plants, irrigation systems, and telecom networks supporting national and regional development.</p></div></article>
      <article class="service-card"><div class="service-body"><span class="service-no">02</span><h3>Roads &amp; Transportation</h3><p>Road corridors, urban mobility infrastructure, logistics-related civil works, and transport-supporting construction delivered through group construction capabilities.</p></div></article>
      <article class="service-card"><div class="service-body"><span class="service-no">03</span><h3>Water &amp; Irrigation</h3><p>Water supply, sewerage, irrigation systems, dams, well drilling, and water-related civil works supporting communities and agriculture.</p></div></article>
      <article class="service-card"><div class="service-body"><span class="service-no">04</span><h3>Dams &amp; Major Engineering Works</h3><p>Major civil engineering structures, dam-related works, and complex infrastructure requiring coordinated design, equipment, and execution.</p></div></article>
      <article class="service-card"><div class="service-body"><span class="service-no">05</span><h3>Buildings &amp; Real Estate</h3><p>Public/private buildings, residential and commercial developments, real estate, and urban development projects.</p></div></article>
      <article class="service-card"><div class="service-body"><span class="service-no">06</span><h3>Engineering Consultancy</h3><p>Multidisciplinary engineering advisory services supporting public and private sector infrastructure and development programs.</p></div></article>
      <article class="service-card"><div class="service-body"><span class="service-no">07</span><h3>Feasibility Studies &amp; Surveys</h3><p>Feasibility studies, hydrological surveys, geophysical surveys, and early-stage technical investigation for informed investment decisions.</p></div></article>
      <article class="service-card"><div class="service-body"><span class="service-no">08</span><h3>Design &amp; Supervision</h3><p>Engineering design, construction supervision, quality control, and technical oversight through project delivery.</p></div></article>
      <article class="service-card"><div class="service-body"><span class="service-no">09</span><h3>Laboratory &amp; Material Testing</h3><p>Advanced materials testing laboratories and quality assurance support for construction and infrastructure projects.</p></div></article>
      <article class="service-card"><div class="service-body"><span class="service-no">10</span><h3>Contract Management &amp; ESIA</h3><p>Contract management, urban planning, and Environmental and Social Impact Assessment (ESIA) services.</p></div></article>
      <article class="service-card"><div class="service-body"><span class="service-no">11</span><h3>Construction Material Production</h3><p>Internal construction input production to strengthen supply-chain reliability and project efficiency.</p></div></article>
      <article class="service-card"><div class="service-body"><span class="service-no">12</span><h3>Tourism, Resorts &amp; Hospitality</h3><p>Eco-tourism, resort development, convention centers, and hospitality assets, including Wanchi Dendi and Langano-related development profiles reported in source materials.</p></div></article>
    </div>
  </div></section>
  <section class="section section-muted"><div class="container split-grid">
    <div class="split-copy"><span class="eyebrow">Integrated delivery</span><h2>Connected subsidiaries, coordinated execution.</h2><p>OCG’s group structure allows design, construction, materials, equipment, and specialized delivery capabilities to work together. Historical performance and backlog figures are reported by their source periods and require confirmation.</p><a class="btn" href="subsidiaries.php">Explore subsidiaries <span aria-hidden="true">→</span></a></div>
    <div class="split-media"><img src="<?= e(image_url('12/walmal-1024x576.webp')) ?>" alt="Infrastructure project" loading="lazy"></div>
  </div></section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
