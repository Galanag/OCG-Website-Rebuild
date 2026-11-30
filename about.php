<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'About OCG';
$pageDescription = 'Learn about Oro-Construction Group: company profile, vision, mission, values, governance, subsidiaries, leadership, strategy, capabilities, QHSE, geographic presence, portfolio, and sustainability commitment.';
$heroTitle = 'About Oro-Construction Group';
$heroEyebrow = 'Who we are';
$heroText = 'A prominent construction and real estate development group based in Ethiopia, delivering integrated infrastructure, engineering, urban development and destination solutions through five specialized subsidiaries.';
$heroImage = '12/6.1-8.webp';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/page-hero.php';

// Data from corporate metadata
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

// Section navigation for on-page navigation
$nav = [
  'overview' => 'Overview',
  'group-profile' => 'Group Profile',
  'subsidiaries' => 'Our Subsidiaries',
  'leadership' => 'Leadership',
  'about-strategy' => 'Strategy',
  'capabilities' => 'Capabilities',
  'technology' => 'Technology',
  'qhse' => 'QHSE',
  'presence' => 'Presence',
  'portfolio' => 'Portfolio',
  'sustainability' => 'Sustainability',
  'commitment' => 'Contact'
];
?>

<main id="main-content" class="about-page">
<?= ocg_page_nav($nav) ?>

<!-- 1. Corporate Overview / About OCG -->
<section class="section about-hero-section" id="overview">
  <div class="container about-editorial">
    <div class="about-editorial-copy">
      <span class="eyebrow">Corporate introduction</span>
      <h2>A construction and development group built for integrated delivery.</h2>
      <p class="about-lead">Oro-Construction Group (OCG) is a prominent construction and real estate development organization based in Ethiopia, dedicated to enhancing the nation's infrastructure and urban landscape.</p>
      <p>The group brings together five specialized subsidiaries—Oromia Construction Corporation (OCC), Oromia Engineering Corporation (ECO), Walabu Construction Share Company, OBM Construction Share Company, and IJA Developers—each contributing distinct capabilities across construction, engineering, real estate, tourism, and hospitality.</p>
      <p>OCG's integrated model connects planning, design, construction, materials, equipment, and destination development under one strategic vision. The group is committed to delivering affordable, accessible, green, and value-driven infrastructure solutions while supporting sustainable development, innovation, and community well-being.</p>
      <div class="about-callout">
        <strong>Institutional context</strong>
        <p>OCG materials include Oromia Sovereign Fund (OSF) branding and the slogan "For Generations | Dhalootaaf | ለትውልድ." The supplied profile does not by itself establish a formal legal ownership relationship; this page presents OSF as institutional/group context unless independently verified.</p>
      </div>
    </div>
    <figure class="about-editorial-media">
      <img src="<?= e(image_url('12/photo_2025-12-17_14-55-02-1024x768.webp')) ?>" alt="OCG infrastructure project in Ethiopia" width="1024" height="768" loading="lazy">
      <figcaption class="media-badge"><strong>Integrated group model</strong><span>Construction, engineering, real estate, tourism and hospitality capabilities.</span></figcaption>
    </figure>
  </div>
</section>

<!-- 2. Group Identity, Purpose, Vision, Mission and Values -->
<section class="section section-muted" id="group-profile">
  <div class="container">
    <div class="section-heading">
      <div>
        <span class="eyebrow">Who we are</span>
        <h2>Specialist subsidiaries, one coordinated group.</h2>
        <p>OCG operates as an integrated group where specialist subsidiaries complement one another across the project lifecycle—from studies and design to construction, materials, property, and destination development.</p>
      </div>
    </div>
    <div class="about-pillars">
      <article class="about-pillar"><span class="eyebrow">Identity</span><h3>Ethiopian group with regional ambition</h3><p>OCG is positioned as a construction, engineering, infrastructure, real estate, and development group serving Ethiopia's infrastructure and urban transformation needs.</p></article>
      <article class="about-pillar"><span class="eyebrow">Business model</span><h3>End-to-end delivery capability</h3><p>The group combines engineering, project management, construction execution, material supply, equipment, and specialized development services.</p></article>
      <article class="about-pillar"><span class="eyebrow">Group structure</span><h3>Five specialist subsidiaries</h3><p>OCC, OBM, Walabu, ECO, and IJA Developers provide focused expertise while supporting shared quality, operational, and strategic objectives.</p></article>
    </div>
  </div>
</section>

<section class="section" id="at-a-glance">
  <div class="container">
    <div class="section-heading">
      <div>
        <span class="eyebrow">Our group at a glance</span>
        <h2>Source-reported scale and capability.</h2>
        <p>Figures below are taken from the supplied OCG profile and are presented with reporting context. They should be confirmed before use as current corporate claims.</p>
      </div>
    </div>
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
    <article class="mission-card about-mission-card"><span class="eyebrow">Our vision</span><h2>East Africa's premier green infrastructure and development group.</h2><p>"OCG aspires to be East Africa's premier green infrastructure and development group by delivering exceptional value for money, operational reliability, and sustainable market leadership."</p></article>
    <article class="mission-card about-mission-card"><span class="eyebrow">Our mission</span><h2>Affordable, accessible, green, value-driven solutions.</h2><p>"To drive regional prosperity and compete effectively in international markets by delivering affordable, accessible, green, and value-driven infrastructure solutions across construction, real estate, tourism, and hospitality."</p></article>
  </div>
</section>

<section class="section" id="values">
  <div class="container">
    <div class="section-heading">
      <div>
        <span class="eyebrow">Our values</span>
        <h2>Ten values guiding every project.</h2>
        <p>OCG's core values shape how we plan, build, and partner across every subsidiary and project.</p>
      </div>
    </div>
    <div class="about-values-grid">
      <?php foreach ($aboutValues as $i => $value): $title = is_array($value) ? ($value['title'] ?? '') : (string)$value; $desc = is_array($value) ? ($value['description'] ?? '') : ''; ?>
        <article class="about-value-card"><div class="about-value-num"><?= e(str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT)) ?></div><h3><?= e($title) ?></h3><?php if ($desc !== ''): ?><p><?= e($desc) ?></p><?php endif; ?></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 3. Our Subsidiaries -->
<section class="section section-muted" id="subsidiaries">
  <div class="container">
    <div class="section-heading">
      <div>
        <span class="eyebrow">Our subsidiaries</span>
        <h2>Five specialist organizations. Distinct expertise. Shared ambition.</h2>
        <p>Oromia Construction Group brings together five specialist organizations across construction, engineering, infrastructure, real estate, and tourism development. Each subsidiary has its own mandate, identity, and capabilities while contributing to a broader development ecosystem.</p>
      </div>
    </div>

    <!-- Subsidiaries jump navigation -->
    <nav class="subsidiaries-jump" aria-label="Subsidiary directory navigation" data-subsidiary-nav>
      <div class="container subsidiaries-jump-inner">
        <span class="subsidiaries-jump-label">Jump to subsidiary</span>
        <div class="subsidiaries-jump-links">
          <?php foreach ($subsidiaries as $sub): $k = e($sub['key']); ?>
            <a class="subsidiaries-jump-link" href="#<?= $k ?>" data-subsidiary-link="<?= $k ?>">
              <span class="subsidiaries-jump-mark"><?= e($sub['short']) ?></span>
              <span><?= e($sub['short']) ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </nav>

    <!-- Subsidiary overview cards -->
    <section class="section subsidiaries-directory" id="subsidiary-directory">
      <div class="container">
        <div class="section-heading">
          <div>
            <span class="eyebrow">Subsidiary directory</span>
            <h2>Distinct organizations, clearly presented.</h2>
            <p>Each profile below prioritizes the subsidiary's own identity, leadership context, areas of work, and capabilities. Historical or source-profile information is labeled where confirmation is required.</p>
          </div>
        </div>

        <div class="subsidiaries-overview-grid">
          <?php foreach ($subsidiaries as $sub): $v = $visuals[$sub['key']] ?? $visuals['occ']; ?>
            <a class="subsidiaries-overview-card" href="#<?= e($sub['key']) ?>" style="--sub-accent:<?= e($v['accent']) ?>;--sub-soft:<?= e($v['soft']) ?>;">
              <span class="subsidiaries-overview-logo">
                <img src="<?= e(base_url() . '/' . ltrim($sub['logo'], '/')) ?>" alt="<?= e($sub['short']) ?> official logo" width="400" height="300" loading="lazy">
              </span>
              <span class="subsidiaries-overview-body">
                <span class="subsidiaries-overview-name"><?= e($sub['name']) ?></span>
                <span class="subsidiaries-overview-spec"><?= e($sub['specialization']) ?></span>
              </span>
              <span class="subsidiaries-overview-arrow" aria-hidden="true">→</span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Detailed subsidiary profiles -->
    <?php foreach ($subsidiaries as $index => $sub):
      $key = $sub['key'];
      $v = $visuals[$key] ?? $visuals['occ'];
      $icons = $areaIcons[$key] ?? $areaIcons['occ'];
      $areas = $sub['areas'] ?? [];
      $projects = $sub['projects'] ?? [];
      $img = $v['image'];
      $sectionClass = $index % 2 === 1 ? 'subsidiary-profile section section-muted' : 'subsidiary-profile section';
    ?>
    <section class="<?= e($sectionClass) ?>" id="<?= e($key) ?>" data-subsidiary-section="<?= e($key) ?>" style="--sub-accent:<?= e($v['accent']) ?>;--sub-soft:<?= e($v['soft']) ?>;">
      <div class="container">
        <div class="subsidiary-profile-shell">
          <div class="subsidiary-profile-head">
            <div class="subsidiary-profile-head-copy">
              <span class="eyebrow">Subsidiary profile</span>
              <h2><?= e($sub['name']) ?></h2>
              <p><?= e($sub['description']) ?></p>
            </div>
            <div class="subsidiary-profile-head-meta">
              <span class="subsidiary-chip"><?= e($sub['category']) ?></span>
              <?php if (!empty($sub['url'])): ?>
                <a class="text-link" href="<?= e($sub['url']) ?>" target="_blank" rel="noopener noreferrer">Official website <span aria-hidden="true">↗</span></a>
              <?php endif; ?>
            </div>
          </div>

          <div class="subsidiary-identity-grid">
            <article class="subsidiary-identity-card subsidiary-leader-card">
              <div class="subsidiary-card-label">Leadership</div>
              <div class="subsidiary-leader-media">
                <?php if (!empty($sub['ceo_image'])): ?>
                  <img src="<?= e(base_url() . '/' . ltrim($sub['ceo_image'], '/')) ?>" alt="<?= e($sub['ceo']) ?>, <?= e($sub['short']) ?> leadership portrait" width="400" height="400" loading="lazy">
                <?php else: ?>
                  <div class="subsidiary-leader-placeholder" role="img" aria-label="Leadership portrait placeholder">
                    <svg viewBox="0 0 120 120" fill="none" aria-hidden="true"><circle cx="60" cy="60" r="60" fill="rgba(18,59,43,0.08)"/><circle cx="60" cy="46" r="20" fill="rgba(18,59,43,0.18)"/><ellipse cx="60" cy="98" rx="34" ry="24" fill="rgba(18,59,43,0.14)"/></svg>
                  </div>
                <?php endif; ?>
              </div>
              <div class="subsidiary-leader-body">
                <p class="subsidiary-leader-name"><?= e($sub['ceo'] ?: 'Leadership to be confirmed') ?></p>
                <p class="subsidiary-leader-title"><?= e($sub['ceo_title'] ?: 'Chief Executive Officer') ?></p>
                <p class="subsidiary-leader-note"><?= e($sub['ceo_note'] ?: 'Leadership details require confirmation.') ?></p>
              </div>
            </article>

            <article class="subsidiary-identity-card subsidiary-details-card">
              <div class="subsidiary-card-label">Organization details</div>
              <p class="subsidiary-acronym"><?= e($sub['short']) ?></p>
              <h3><?= e($sub['name']) ?></h3>
              <?php if (!empty($sub['motto'])): ?>
                <p class="subsidiary-motto">"<?= e($sub['motto']) ?>"</p>
              <?php else: ?>
                <p class="subsidiary-motto subsidiary-motto-neutral">Specialist mandate</p>
              <?php endif; ?>
              <p class="subsidiary-mandate"><?= e($sub['mandate'] ?? '') ?></p>
              <p class="subsidiary-specialization"><strong>Main specialization:</strong> <?= e($sub['specialization'] ?? '') ?></p>
              <div class="subsidiary-tags" aria-label="<?= e($sub['short']) ?> capability tags">
                <?php foreach (array_slice($sub['capabilities'] ?? [], 0, 4) as $cap): ?>
                  <span class="subsidiary-tag"><?= e($cap) ?></span>
                <?php endforeach; ?>
              </div>
            </article>

            <article class="subsidiary-identity-card subsidiary-logo-card">
              <div class="subsidiary-card-label">Official identity</div>
              <div class="subsidiary-logo-frame">
                <img src="<?= e(base_url() . '/' . ltrim($sub['logo'], '/')) ?>" alt="<?= e($sub['name']) ?> official logo" width="500" height="400" loading="lazy">
              </div>
              <p class="subsidiary-logo-caption">Official <?= e($sub['short']) ?> logo presented with preserved aspect ratio and neutral background.</p>
            </article>
          </div>

          <div class="subsidiary-content-grid">
            <div class="subsidiary-main-col">
              <div class="subsidiary-block">
                <div class="subsidiary-block-head">
                  <span class="eyebrow">Areas of work</span>
                  <h3><?= e($sub['short']) ?> services and specialist capabilities</h3>
                  <p>Core work areas drawn from available source materials and existing project records. Detailed scope should be confirmed against current subsidiary documentation.</p>
                </div>
                <div class="subsidiary-areas-grid">
                  <?php foreach ($areas as $i => $area): ?>
                    <article class="subsidiary-area-card">
                      <span class="subsidiary-area-icon"><?= sub_icon($icons[$i % count($icons)] ?? 'building') ?></span>
                      <div>
                        <h4><?= e($area['title'] ?? '') ?></h4>
                        <p><?= e($area['text'] ?? '') ?></p>
                      </div>
                    </article>
                  <?php endforeach; ?>
                </div>
              </div>

              <div class="subsidiary-block">
                <div class="subsidiary-block-head">
                  <span class="eyebrow"><?= !empty($projects) ? 'Projects and references' : 'Operational capabilities' ?></span>
                  <h3><?= !empty($projects) ? 'Representative project references' : 'Operational capability profile' ?></h3>
                  <p><?= !empty($projects) ? 'Only project references supported by existing site assets or source-profile mentions are shown. Unverified project claims are not added.' : 'Where verified project records are limited, the profile highlights documented operational capabilities and service scope.' ?></p>
                </div>
                <?php if (!empty($projects)): ?>
                  <div class="subsidiary-project-grid">
                    <?php foreach ($projects as $project): ?>
                      <article class="subsidiary-project-card">
                        <div class="subsidiary-project-image">
                          <img src="<?= e(image_url($project['image'] ?? '12/6.1-8.webp')) ?>" alt="<?= e($project['title'] ?? $sub['short'] . ' project') ?>" width="1024" height="640" loading="lazy">
                        </div>
                        <div class="subsidiary-project-body">
                          <p class="subsidiary-project-meta"><?= e($project['status'] ?? 'Reference') ?></p>
                          <h4><?= e($project['title'] ?? '') ?></h4>
                          <p><?= e($project['scope'] ?? '') ?></p>
                          <dl class="subsidiary-project-dl">
                            <div><dt>Location</dt><dd><?= e($project['location'] ?? 'Ethiopia') ?></dd></div>
                            <div><dt>Subsidiary</dt><dd><?= e($sub['short']) ?></dd></div>
                            <div><dt>Source</dt><dd><?= e($project['source'] ?? 'Source profile') ?></dd></div>
                          </dl>
                        </div>
                      </article>
                    <?php endforeach; ?>
                  </div>
                <?php else: ?>
                  <div class="subsidiary-capability-panel">
                    <?php foreach (array_slice($sub['capabilities'] ?? [], 0, 6) as $cap): ?>
                      <div class="subsidiary-capability-item"><span class="subsidiary-capability-dot" aria-hidden="true"></span><span><?= e($cap) ?></span></div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <aside class="subsidiary-side-col">
              <div class="subsidiary-side-card subsidiary-side-visual">
                <img src="<?= e(image_url($img)) ?>" alt="<?= e($sub['short']) ?> related visual" width="1024" height="680" loading="lazy">
                <div class="subsidiary-side-visual-overlay">
                  <span class="subsidiary-chip"><?= e($sub['short']) ?></span>
                  <p><?= e($sub['category']) ?></p>
                </div>
              </div>

              <div class="subsidiary-side-card">
                <div class="subsidiary-card-label">At a glance</div>
                <dl class="subsidiary-facts">
                  <div><dt>Organization</dt><dd><?= e($sub['name']) ?></dd></div>
                  <div><dt>Mandate</dt><dd><?= e($sub['mandate'] ?? '') ?></dd></div>
                  <div><dt>Specialization</dt><dd><?= e($sub['specialization'] ?? '') ?></dd></div>
                  <?php if (!empty($sub['url'])): ?><div><dt>Website</dt><dd><a href="<?= e($sub['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e(preg_replace('#^https?://#','',rtrim($sub['url'],'/'))) ?></a></dd></div><?php endif; ?>
                </dl>
              </div>

              <div class="subsidiary-side-card subsidiary-side-note">
                <div class="subsidiary-card-label">Source note</div>
                <p><?= e($sub['profile_note'] ?? 'Source-profile information requires confirmation before being presented as current operational fact.') ?></p>
              </div>
            </aside>
          </div>
        </div>
      </div>
    </section>
    <?php endforeach; ?>

    <!-- Subsidiaries closing -->
    <section class="section section-muted">
      <div class="container">
        <div class="subsidiaries-closing">
          <div>
            <span class="eyebrow">Group context</span>
            <h2>A coordinated ecosystem of specialist organizations.</h2>
            <p>OCG provides a shared platform for collaboration, while each subsidiary maintains its own identity, mandate, and delivery focus. For project inquiries, partnerships, or subsidiary-specific engagement, contact OCG through the main contact channel.</p>
          </div>
          <div class="subsidiaries-closing-actions">
            <a class="btn" href="contact.php">Contact OCG</a>
            <a class="btn btn-outline" href="projects.php">View projects</a>
          </div>
        </div>
      </div>
    </section>
  </div>
</section>

<!-- 4. Leadership and Organizational Structure -->
<?php
$leadershipData = $leadership ?? ['executives' => [], 'board' => [], 'reporting_note' => ''];
$executivesData = is_array($leadershipData['executives'] ?? null) ? $leadershipData['executives'] : [];
$boardMembers = is_array($leadershipData['board'] ?? null) ? $leadershipData['board'] : [];
$reportingNote = (string)($leadershipData['reporting_note'] ?? '');
$ceo = $executivesData[0] ?? null;
$deputies = array_values(array_filter($executivesData, static fn($p) => ($p['level'] ?? '') === 'deputy'));
?>

<section class="section section-muted" id="leadership">
  <div class="container">
    <div class="section-heading">
      <div>
        <span class="eyebrow">Leadership & Governance</span>
        <h2>Executive leadership and Board oversight.</h2>
        <p>This section separates executive leadership from the Board of Directors. Executive reporting relationships shown are based on the supplied OCG company profile and are labeled where confirmation is required. Board members are presented as an independent governance body, not as part of the executive reporting chain.</p>
      </div>
    </div>

    <div class="hero-actions" style="margin-top:20px">
      <a class="btn" href="#executive-leadership">Executive Leadership</a>
      <a class="btn btn-outline" href="#board">Board of Directors</a>
      <a class="btn btn-outline" href="#org-structure">Organizational Structure</a>
    </div>

    <aside class="about-callout leadership-callout">
      <strong>Verification note</strong>
      <p>Names, titles, and reporting relationships are sourced from the supplied OCG company profile/PDF and current repository leadership data. Current appointments, official titles, biographies, and portrait identities require official OCG confirmation before external publication as final corporate facts.</p>
    </aside>

    <!-- Organizational Structure Chart -->
    <div class="section-muted" id="org-structure" style="margin-top: 48px;">
      <div class="container">
        <div class="section-heading"><div><span class="eyebrow">Organizational structure</span><h2>Executive hierarchy based on verified source structure</h2><p>The chart below presents the Group CEO and Deputy CEOs as reported in the supplied OCG profile. It does not invent subsidiary CEO names, directorate reporting lines, or Board reporting relationships.</p></div></div>
        <div class="org-chart" data-org-chart aria-label="OCG executive organizational hierarchy">
          <?php if ($ceo): ?>
            <div class="org-level org-level-ceo">
              <?= ocg_leadership_card($ceo, 'Executive Leadership', true) ?>
            </div>
            <div class="org-connector-stack" aria-hidden="true"><span></span><span></span></div>
            <div class="org-level org-level-deputies">
              <?php foreach ($deputies as $deputy): ?>
                <div class="org-deputy-node">
                  <div class="org-node-connector" aria-hidden="true"></div>
                  <?= ocg_leadership_card($deputy, 'Executive Leadership', false) ?>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
        <p class="about-note" style="margin-top:24px"><?= e($reportingNote) ?></p>
      </div>
    </div>

    <!-- Executive Leadership Cards -->
    <section class="section" id="executive-leadership">
      <div class="container">
        <div class="section-heading"><div><span class="eyebrow">Executive Leadership</span><h2>Group executive management</h2><p>Executive profiles below reflect the leadership entries currently represented in source/profile data. Detailed biographies and portrait identities should be confirmed by OCG.</p></div></div>
        <div class="leadership-cards-grid">
          <?php foreach ($executivesData as $person): ?>
            <?= ocg_leadership_card($person, 'Executive Leadership', ($person['level'] ?? '') === 'ceo') ?>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Board of Directors -->
    <section class="section section-muted" id="board">
      <div class="container">
        <div class="section-heading"><div><span class="eyebrow">Board of Directors</span><h2>Independent governance oversight</h2><p>The Board of Directors is presented separately from executive management. No executive reporting lines are drawn between Board members.</p></div></div>
        <div class="board-cards-grid">
          <?php foreach ($boardMembers as $person): ?>
            <?= ocg_board_card($person) ?>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Governance & Accountability -->
    <section class="section" id="governance">
      <div class="container">
        <div class="section-heading"><div><span class="eyebrow">Governance & accountability</span><h2>Distinct roles, aligned responsibility</h2><p>OCG's source profile describes a dual-tier structure that balances strategic oversight with operational execution. This page presents governance and executive management as related but distinct functions.</p></div></div>
        <div class="about-two-col">
          <article class="about-panel"><h3>Board oversight</h3><p>The Board of Directors provides governance oversight at group level. Public information shown here is limited to names and titles reported in the supplied profile and should be confirmed before external publication.</p></article>
          <article class="about-panel"><h3>Executive management</h3><p>Executive leadership is responsible for day-to-day strategic direction and operational execution within the reported structure. Reporting lines shown are limited to relationships supported by the supplied profile.</p></article>
        </div>
      </div>
    </section>
  </div>
</section>

<!-- 5. Strategy and Strategic Pillars -->
<?php
// Include the shared strategy component
$options = [
    'standalone' => false,
    'id_prefix' => 'about-',
    'include_hero' => false,
];
require __DIR__ . '/includes/strategy-component.php';
?>

<!-- 6. Capabilities, Technology, QHSE, Presence, Portfolio, Sustainability -->
<!-- These sections are already in the original about.php and remain largely unchanged -->

<!-- Capabilities -->
<section class="section" id="capabilities">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">Operational capabilities</span><h2>Coverage across the built environment.</h2><p>OCG's capabilities span infrastructure delivery, engineering services, production inputs, and development assets, grounded in the supplied profile.</p></div></div>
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

<!-- Technology & Operational Excellence -->
<section class="section section-muted" id="technology">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">Technology & operational excellence</span><h2>Modern systems supporting disciplined delivery.</h2><p>The supplied profile describes a move toward tech-forward operations. Existing practices and future strategic plans are presented separately where the source distinguishes them.</p></div></div>
    <div class="about-two-col">
      <div class="about-panel"><h3>Systems and practices reported</h3><ul class="about-list-clean"><li>Enterprise Resource Planning (ERP) systems for operational coordination.</li><li>GPS fleet tracking and drone mapping for project visibility and control.</li><li>International Financial Reporting Standards (IFRS) adoption.</li><li>Result-Based Monitoring and Evaluation Framework (RBMEF).</li><li>Equipment and machinery management with maintenance and inspection discipline.</li><li>Integrated supply chains across subsidiaries and project operations.</li></ul></div>
      <div class="about-panel"><h3>Digital transformation direction</h3><p>The profile references modernization, BIM/digital transformation, and tech-forward growth as strategic directions. These are presented as planned or evolving capabilities unless independently verified as fully implemented across all subsidiaries.</p><p class="about-note">Where the source uses forward-looking language, OCG treats it as strategic intent rather than completed deployment.</p></div>
    </div>
  </div>
</section>

<!-- QHSE & Certifications -->
<section class="section" id="qhse">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">QHSE & certifications</span><h2>Quality, health, safety, and environment.</h2><p>Certifications below are reported in the supplied profile. They should be displayed with entity scope and treated as requiring validity verification.</p></div></div>
    <div class="about-metrics">
      <div class="about-metric"><strong>ISO 9001:2015</strong><span>Quality Management Systems — reported for OCG/ECO and OCC in source materials. Verify current scope and certificate validity.</span></div>
      <div class="about-metric"><strong>ISO 14001:2015</strong><span>Environmental Management Systems — reported for OCC. Verify current validity and entity coverage.</span></div>
      <div class="about-metric"><strong>ISO 45001:2018</strong><span>Occupational Health and Safety Management Systems — reported for OCC. Verify current validity and entity coverage.</span></div>
    </div>
    <p class="about-note">This page does not imply that every subsidiary holds every certification, and does not present certifications as currently valid without verification.</p>
  </div>
</section>

<!-- Geographic Presence -->
<section class="section section-muted" id="presence">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">Geographic presence</span><h2>Operational footprint and strategic properties.</h2><p>The supplied profile identifies locations and property types supporting OCG operations. Presence is described carefully: not every listed location contains every facility type.</p></div></div>
    <div class="about-two-col">
      <div class="about-panel"><h3>Locations referenced in the profile</h3><div class="chip-list"><?php foreach (['Addis Ababa','Adama','Ambo','Arjo','Metu','Dukem','Langano'] as $loc): ?><span class="chip"><?= e($loc) ?></span><?php endforeach; ?></div><p style="margin-top:16px">These locations support offices, warehouses, operational facilities, logistics, and/or hospitality assets as reported by the source profile.</p></div>
      <div class="about-panel"><h3>How the footprint supports delivery</h3><ul class="about-list-clean"><li>Administrative and coordination offices support project management and decision-making.</li><li>Warehouses and yards support material storage, equipment readiness, and logistics.</li><li>Hospitality and destination assets support business travel and tourism development.</li><li>Regional presence improves responsiveness to local project and market needs.</li></ul></div>
    </div>
  </div>
</section>

<!-- Portfolio & National Impact -->
<section class="section" id="portfolio">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">Portfolio & national impact</span><h2>Reported delivery across Ethiopia.</h2><p>OCG's source profile reports active and completed work across building, water, road, industrial, and specialized service categories. Portfolio figures are source-period data and require confirmation before use as current totals.</p></div></div>
    <div class="about-metrics">
      <div class="about-metric"><strong>77.7B ETB</strong><span>Reported ongoing project portfolio (source profile). Subsidiary breakdown: OCC 62.2B, Walabu 8.1B, OBM 7.5B ETB.</span></div>
      <div class="about-metric"><strong>Federal & regional</strong><span>Projects reported across federal ministries, regional states, and Oromia cities, with geographic reach extending beyond Finfinne.</span></div>
      <div class="about-metric"><strong>Multi-sector impact</strong><span>Buildings, roads, water supply, irrigation, dams, industrial parks, tourism, and specialized engineering services.</span></div>
    </div>
    <p class="about-note">Completed-project categories and geographic distribution are based on the supplied profile; project-level claims should be validated against official project records before publication as current statements.</p>
  </div>
</section>

<!-- Sustainability & Social Responsibility -->
<section class="section section-muted" id="sustainability">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow">Sustainability & social responsibility</span><h2>Responsible development with long-term value.</h2><p>The profile frames OCG's work around green construction, environmental stewardship, and community contribution. This section avoids inventing specific CSR projects not documented in the source.</p></div></div>
    <div class="about-pillars">
      <article class="about-pillar"><span class="eyebrow">Environment</span><h3>Green construction & stewardship</h3><p>Commitment to sustainable practices, responsible materials, environmental management, and climate-resilient development.</p></article>
      <article class="about-pillar"><span class="eyebrow">Community</span><h3>Economic and social contribution</h3><p>Infrastructure, housing, water, tourism, and urban projects support employment, access to services, and local economic activity.</p></article>
      <article class="about-pillar"><span class="eyebrow">Responsibility</span><h3>Responsible development</h3><p>OCG emphasizes quality, safety, environmental care, and long-term value in the communities where it operates.</p></article>
    </div>
  </div>
</section>

<!-- 7. Contact / Partnership Call to Action -->
<section class="section section-dark about-commitment" id="commitment">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow eyebrow-light">Contact & Partnership</span><h2>Building infrastructure that serves generations.</h2><p style="color:#d7e5dc;max-width:760px">Guided by its vision and mission, OCG is committed to delivering affordable, accessible, green, and value-driven solutions through disciplined execution, integrated subsidiary capability, and responsible development.</p></div></div>
    <div class="cta-band-actions" style="margin-top:8px">
      <a class="btn btn-light" href="subsidiaries.php">Explore our subsidiaries <span aria-hidden="true">→</span></a>
      <a class="btn" href="projects.php" style="background:transparent;border-color:rgba(255,255,255,.5);color:#fff">Explore our projects</a>
      <a class="btn" href="contact.php" style="background:transparent;border-color:rgba(255,255,255,.5);color:#fff">Contact OCG</a>
    </div>
  </div>
</section>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>