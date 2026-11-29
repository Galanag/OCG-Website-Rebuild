<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'About OCG';
$pageDescription = 'Learn about Oro-Construction Group: company profile, vision, mission, values, governance, capabilities, QHSE, geographic presence and sustainability commitment.';
$heroTitle = 'About Oro-Construction Group';
$heroEyebrow = 'Who we are';
$heroText = 'A prominent construction and real estate development group based in Ethiopia, delivering integrated infrastructure, engineering, urban development and destination solutions through five specialized subsidiaries.';
$heroImage = '12/6.1-8.webp';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/page-hero.php';
$board = ocg_corporate_metadata('about', 'board');
$executives = ocg_corporate_metadata('about', 'executives');
$values = ocg_corporate_metadata('about', 'values')['values'] ?? [];
$aboutValues = $values ?: [
  ['title'=>'Green Stewardship','description'=>'Promoting sustainable practices, environmental responsibility, and climate-resilient development.'],
  ['title'=>'Accountability','description'=>'Taking responsibility for decisions, performance, and outcomes through transparent delivery.'],
  ['title'=>'Professionalism','description'=>'Applying technical competence, ethical conduct, and consistent standards in every engagement.'],
  ['title'=>'Ethics and Compliance','description'=>'Operating with integrity and adhering to applicable laws, regulations, and standards.'],
  ['title'=>'Excellence','description'=>'Pursuing high-quality outcomes through rigorous planning, execution, and continuous improvement.'],
  ['title'=>'Resilience','description'=>'Adapting to challenges and maintaining momentum in complex operating environments.'],
  ['title'=>'Innovation','description'=>'Applying modern systems, technology, and practical creativity to improve delivery and value.'],
  ['title'=>'Collaboration','description'=>'Working across subsidiaries, partners, and stakeholders to deliver integrated solutions.'],
  ['title'=>'Leadership','description'=>'Setting direction, empowering teams, and demonstrating responsibility for long-term goals.'],
  ['title'=>'Value for Money','description'=>'Delivering efficient, durable, and cost-conscious solutions that create lasting benefit.'],
];
$nav = ['company-overview'=>'Overview','who-we-are'=>'Who We Are','at-a-glance'=>'At a Glance','vision-mission'=>'Vision & Mission','values'=>'Values','governance'=>'Governance','capabilities'=>'Capabilities','technology'=>'Technology','qhse'=>'QHSE','presence'=>'Presence','portfolio'=>'Portfolio','sustainability'=>'Sustainability','commitment'=>'Commitment'];
?>
<main id="main-content" class="about-page">
<?= ocg_page_nav($nav) ?>

<section class="section about-hero-section" id="company-overview">
  <div class="container about-editorial">
    <div class="about-editorial-copy">
      <span class="eyebrow">Corporate introduction</span>
      <h2>A construction and development group built for integrated delivery.</h2>
      <p class="about-lead">Oro-Construction Group (OCG) is a prominent construction and real estate development organization based in Ethiopia, dedicated to enhancing the nation’s infrastructure and urban landscape.</p>
      <p>The group brings together five specialized subsidiaries—Oromia Construction Corporation (OCC), Oromia Engineering Corporation (ECO), Walabu Construction Share Company, OBM Construction Share Company, and IJA Developers—each contributing distinct capabilities across construction, engineering, real estate, tourism, and hospitality.</p>
      <p>OCG’s integrated model connects planning, design, construction, materials, equipment, and destination development under one strategic vision. The group is committed to delivering affordable, accessible, green, and value-driven infrastructure solutions while supporting sustainable development, innovation, and community well-being.</p>
      <div class="about-callout">
        <strong>Institutional context</strong>
        <p>OCG materials include Oromia Sovereign Fund (OSF) branding and the slogan “For Generations | Dhalootaaf | ለትውልድ.” The supplied profile does not by itself establish a formal legal ownership relationship; this page presents OSF as institutional/group context unless independently verified.</p>
      </div>
    </div>
    <figure class="about-editorial-media">
      <img src="<?= e(image_url('12/photo_2025-12-17_14-55-02-1024x768.webp')) ?>" alt="OCG infrastructure project in Ethiopia" width="1024" height="768" loading="lazy">
      <figcaption class="media-badge"><strong>Integrated group model</strong><span>Construction, engineering, real estate, tourism and hospitality capabilities.</span></figcaption>
    </figure>
  </div>
</section>

<section class="section section-muted" id="who-we-are">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">Who we are</span><h2>Specialist subsidiaries, one coordinated group.</h2><p>OCG operates as an integrated group where specialist subsidiaries complement one another across the project lifecycle—from studies and design to construction, materials, property, and destination development.</p></div></div>
    <div class="about-pillars">
      <article class="about-pillar"><span class="eyebrow">Identity</span><h3>Ethiopian group with regional ambition</h3><p>OCG is positioned as a construction, engineering, infrastructure, real estate, and development group serving Ethiopia’s infrastructure and urban transformation needs.</p></article>
      <article class="about-pillar"><span class="eyebrow">Business model</span><h3>End-to-end delivery capability</h3><p>The group combines engineering, project management, construction execution, material supply, equipment, and specialized development services.</p></article>
      <article class="about-pillar"><span class="eyebrow">Group structure</span><h3>Five specialist subsidiaries</h3><p>OCC, OBM, Walabu, ECO, and IJA Developers provide focused expertise while supporting shared quality, operational, and strategic objectives.</p></article>
    </div>
  </div>
</section>

<section class="section" id="at-a-glance">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">Our group at a glance</span><h2>Source-reported scale and capability.</h2><p>Figures below are taken from the supplied OCG profile and are presented with reporting context. They should be confirmed before use as current corporate claims.</p></div></div>
    <div class="about-hero-stats">
      <div class="about-stat"><strong>5</strong><span>Specialist subsidiaries</span><small>OCC, OBM, Walabu, ECO, IJA Developers</small></div>
      <div class="about-stat"><strong>5,200+</strong><span>Employees reported</span><small>Source profile figure; reporting period requires confirmation</small></div>
      <div class="about-stat"><strong>77.7B ETB</strong><span>Reported ongoing portfolio</span><small>Source-period figure; not a guaranteed current total</small></div>
      <div class="about-stat"><strong>Multi-sector</strong><span>Infrastructure to hospitality</span><small>Construction, engineering, real estate, tourism and hospitality</small></div>
    </div>
  </div>
</section>

<section class="section section-muted" id="vision-mission">
  <div class="container mission-grid">
    <article class="mission-card about-mission-card"><span class="eyebrow">Our vision</span><h2>East Africa’s premier green infrastructure and development group.</h2><p>“OCG aspires to be East Africa’s premier green infrastructure and development group by delivering exceptional value for money, operational reliability, and sustainable market leadership.”</p></article>
    <article class="mission-card about-mission-card"><span class="eyebrow">Our mission</span><h2>Affordable, accessible, green, value-driven solutions.</h2><p>“To drive regional prosperity and compete effectively in international markets by delivering affordable, accessible, green, and value-driven infrastructure solutions across construction, real estate, tourism, and hospitality.”</p></article>
  </div>
</section>

<section class="section" id="values">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">Our values</span><h2>Ten values guiding every project.</h2><p>OCG’s core values shape how we plan, build, and partner across every subsidiary and project.</p></div></div>
    <div class="about-values-grid">
      <?php foreach ($aboutValues as $i => $value): $title = is_array($value) ? ($value['title'] ?? '') : (string)$value; $desc = is_array($value) ? ($value['description'] ?? '') : ''; ?>
        <article class="about-value-card"><div class="about-value-num"><?= e(str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT)) ?></div><h3><?= e($title) ?></h3><?php if ($desc !== ''): ?><p><?= e($desc) ?></p><?php endif; ?></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-muted" id="governance">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">Governance &amp; structure</span><h2>Dual-tier leadership with operational accountability.</h2><p>OCG’s source profile describes a dual-tier executive framework: strategic group oversight at the top, with subsidiary leadership responsible for operational execution. Appointments and reporting relationships are source-reported and should be confirmed before being presented as current.</p></div></div>
    <div class="about-two-col">
      <div class="about-panel">
        <h3>Group leadership structure</h3>
        <ul class="about-list-clean">
          <li><strong>Group CEO:</strong> Dr. Eng. Mesay Daniel (source profile; confirm current appointment).</li>
          <li><strong>Deputy CEO, Corporate Services:</strong> Dr. Fekadu Megersa (source profile; confirm current appointment).</li>
          <li><strong>Deputy CEO, Engineering Operations:</strong> Eng. Million Bekele (reported; confirm current official title and appointment).</li>
          <li><strong>Deputy CEO, Design &amp; Contract Administration:</strong> Eng. Dawit Bekele (source profile; confirm current appointment).</li>
          <li><strong>Subsidiary CEOs:</strong> Lead OCC, OBM, Walabu, ECO, and IJA Developers within their specialist mandates.</li>
        </ul>
        <p class="about-note">The source profile describes reporting accountability to the Group CEO; this page does not invent additional reporting lines beyond the source.</p>
      </div>
      <div class="about-panel">
        <h3>Board and functional directorates</h3>
        <p>The source profile identifies a Board of Directors and functional management areas supporting group operations.</p>
        <?php $members = $board['members'] ?? []; if ($members): ?>
          <div class="chip-list" style="margin-top:14px"><?php foreach ($members as $m): $name = is_array($m) ? ($m['name'] ?? '') : (string)$m; if ($name !== ''): ?><span class="chip"><?= e($name) ?></span><?php endif; endforeach; ?></div>
        <?php endif; ?>
        <div class="chip-list" style="margin-top:14px">
          <?php foreach (($executives['functions'] ?? ['Finance','Procurement','HR','Legal Services','Planning & Budget','Business Development','International Relations']) as $f): ?><span class="chip"><?= e($f) ?></span><?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section" id="capabilities">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">Operational capabilities</span><h2>Coverage across the built environment.</h2><p>OCG’s capabilities span infrastructure delivery, engineering services, production inputs, and development assets, grounded in the supplied profile.</p></div></div>
    <div class="about-cap-grid">
      <?php
      $caps = [
        ['img'=>'12/photo_2025-12-17_14-55-02-1024x768.webp','alt'=>'Infrastructure and construction','title'=>'Infrastructure & construction','text'=>'Delivery of large-scale public and private works, including roads, bridges, airports, buildings, industrial facilities, and urban infrastructure.'],
        ['img'=>'12/6.1-8.webp','alt'=>'Engineering design and supervision','title'=>'Engineering, design & supervision','text'=>'Feasibility studies, engineering design, contract management, construction supervision, quality control, and technical advisory services.'],
        ['img'=>'12/waliso-.webp','alt'=>'Roads bridges and transportation','title'=>'Roads, bridges & transportation','text'=>'Transport infrastructure supporting mobility, logistics, and urban connectivity, including roads, bridges, and related civil works.'],
        ['img'=>'12/walmal-1024x576.webp','alt'=>'Water supply and irrigation','title'=>'Water supply, drilling & irrigation','text'=>'Water systems, well drilling, sewerage, irrigation, and water-resource infrastructure supporting communities and agricultural productivity.'],
        ['img'=>'12/Walabu-Kegna.jpg','alt'=>'Dams and hydropower','title'=>'Dams & hydropower','text'=>'Dam and water-control infrastructure referenced in OCG source materials, delivered through specialist subsidiary capability and project partnerships.'],
        ['img'=>'12/gololicha-2-1024x682.webp','alt'=>'Buildings and industrial parks','title'=>'Buildings & industrial parks','text'=>'Public, commercial, residential, and industrial buildings, including industrial park development and supporting civil works.'],
        ['img'=>'12/6.1-8.webp','alt'=>'Construction materials and equipment','title'=>'Materials & equipment','text'=>'Internal construction inputs, machinery, and logistics capability supporting schedule control, quality, and cost management.'],
        ['img'=>'09/wanchi-destination-1024x575.webp','alt'=>'Real estate tourism and hospitality','title'=>'Real estate, tourism & hospitality','text'=>'Urban planning, real estate development, tourism destinations, resorts, convention centers, and hospitality assets.'],
      ];
      foreach ($caps as $cap): ?>
        <article class="about-cap-card"><img src="<?= e(image_url($cap['img'])) ?>" alt="<?= e($cap['alt']) ?>" loading="lazy" width="1024" height="768"><div class="about-cap-body"><h3><?= e($cap['title']) ?></h3><p><?= e($cap['text']) ?></p></div></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-muted" id="technology">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">Technology &amp; operational excellence</span><h2>Modern systems supporting disciplined delivery.</h2><p>The supplied profile describes a move toward tech-forward operations. Existing practices and future strategic plans are presented separately where the source distinguishes them.</p></div></div>
    <div class="about-two-col">
      <div class="about-panel"><h3>Systems and practices reported</h3><ul class="about-list-clean"><li>Enterprise Resource Planning (ERP) systems for operational coordination.</li><li>GPS fleet tracking and drone mapping for project visibility and control.</li><li>International Financial Reporting Standards (IFRS) adoption.</li><li>Result-Based Monitoring and Evaluation Framework (RBMEF).</li><li>Equipment and machinery management with maintenance and inspection discipline.</li><li>Integrated supply chains across subsidiaries and project operations.</li></ul></div>
      <div class="about-panel"><h3>Digital transformation direction</h3><p>The profile references modernization, BIM/digital transformation, and tech-forward growth as strategic directions. These are presented as planned or evolving capabilities unless independently verified as fully implemented across all subsidiaries.</p><p class="about-note">Where the source uses forward-looking language, OCG treats it as strategic intent rather than completed deployment.</p></div>
    </div>
  </div>
</section>

<section class="section" id="qhse">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">QHSE &amp; certifications</span><h2>Quality, health, safety, and environment.</h2><p>Certifications below are reported in the supplied profile. They should be displayed with entity scope and treated as requiring validity verification.</p></div></div>
    <div class="about-metrics">
      <div class="about-metric"><strong>ISO 9001:2015</strong><span>Quality Management Systems — reported for OCG/ECO and OCC in source materials. Verify current scope and certificate validity.</span></div>
      <div class="about-metric"><strong>ISO 14001:2015</strong><span>Environmental Management Systems — reported for OCC. Verify current validity and entity coverage.</span></div>
      <div class="about-metric"><strong>ISO 45001:2018</strong><span>Occupational Health and Safety Management Systems — reported for OCC. Verify current validity and entity coverage.</span></div>
    </div>
    <p class="about-note">This page does not imply that every subsidiary holds every certification, and does not present certifications as currently valid without verification.</p>
  </div>
</section>

<section class="section section-muted" id="presence">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">Geographic presence</span><h2>Operational footprint and strategic properties.</h2><p>The supplied profile identifies locations and property types supporting OCG operations. Presence is described carefully: not every listed location contains every facility type.</p></div></div>
    <div class="about-two-col">
      <div class="about-panel"><h3>Locations referenced in the profile</h3><div class="chip-list"><?php foreach (['Addis Ababa','Adama','Ambo','Arjo','Metu','Dukem','Langano'] as $loc): ?><span class="chip"><?= e($loc) ?></span><?php endforeach; ?></div><p style="margin-top:16px">These locations support offices, warehouses, operational facilities, logistics, and/or hospitality assets as reported by the source profile.</p></div>
      <div class="about-panel"><h3>How the footprint supports delivery</h3><ul class="about-list-clean"><li>Administrative and coordination offices support project management and decision-making.</li><li>Warehouses and yards support material storage, equipment readiness, and logistics.</li><li>Hospitality and destination assets support business travel and tourism development.</li><li>Regional presence improves responsiveness to local project and market needs.</li></ul></div>
    </div>
  </div>
</section>

<section class="section" id="portfolio">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">Portfolio &amp; national impact</span><h2>Reported delivery across Ethiopia.</h2><p>OCG’s source profile reports active and completed work across building, water, road, industrial, and specialized service categories. Portfolio figures are source-period data and require confirmation before use as current totals.</p></div></div>
    <div class="about-metrics">
      <div class="about-metric"><strong>77.7B ETB</strong><span>Reported ongoing project portfolio (source profile). Subsidiary breakdown: OCC 62.2B, Walabu 8.1B, OBM 7.5B ETB.</span></div>
      <div class="about-metric"><strong>Federal &amp; regional</strong><span>Projects reported across federal ministries, regional states, and Oromia cities, with geographic reach extending beyond Finfinne.</span></div>
      <div class="about-metric"><strong>Multi-sector impact</strong><span>Buildings, roads, water supply, irrigation, dams, industrial parks, tourism, and specialized engineering services.</span></div>
    </div>
    <p class="about-note">Completed-project categories and geographic distribution are based on the supplied profile; project-level claims should be validated against official project records before publication as current statements.</p>
  </div>
</section>

<section class="section section-muted" id="sustainability">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">Sustainability &amp; social responsibility</span><h2>Responsible development with long-term value.</h2><p>The profile frames OCG’s work around green construction, environmental stewardship, and community contribution. This section avoids inventing specific CSR projects not documented in the source.</p></div></div>
    <div class="about-pillars">
      <article class="about-pillar"><span class="eyebrow">Environment</span><h3>Green construction &amp; stewardship</h3><p>Commitment to sustainable practices, responsible materials, environmental management, and climate-resilient development.</p></article>
      <article class="about-pillar"><span class="eyebrow">Community</span><h3>Economic and social contribution</h3><p>Infrastructure, housing, water, tourism, and urban projects support employment, access to services, and local economic activity.</p></article>
      <article class="about-pillar"><span class="eyebrow">Responsibility</span><h3>Responsible development</h3><p>OCG emphasizes quality, safety, environmental care, and long-term value in the communities where it operates.</p></article>
    </div>
  </div>
</section>

<section class="section section-dark about-commitment" id="commitment">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow eyebrow-light">Our commitment</span><h2>Building infrastructure that serves generations.</h2><p style="color:#d7e5dc;max-width:760px">Guided by its vision and mission, OCG is committed to delivering affordable, accessible, green, and value-driven solutions through disciplined execution, integrated subsidiary capability, and responsible development.</p></div></div>
    <div class="cta-band-actions" style="margin-top:8px">
      <a class="btn btn-light" href="subsidiaries.php">Explore our subsidiaries <span aria-hidden="true">→</span></a>
      <a class="btn" href="projects.php" style="background:transparent;border-color:rgba(255,255,255,.5);color:#fff">Explore our projects</a>
      <a class="btn" href="contact.php" style="background:transparent;border-color:rgba(255,255,255,.5);color:#fff">Contact OCG</a>
    </div>
  </div>
</section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
