<?php
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Subsidiaries';
$pageDescription = 'Explore OCG\'s five specialist subsidiary organizations: Oromia Construction Corporation, OBM Construction Share Company, Walabu Construction Share Company, Engineering Corporation of Oromia, and IJA Developers.';
$bodyClass = 'page-subsidiaries';
$canonicalUrl = base_url() . '/subsidiaries.php';

function sub_icon(string $name): string {
    $icons = [
        'road' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19L8 5h8l4 14"/><path d="M12 5v3m0 4v3m0 4v.01"/></svg>',
        'water' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3C8 8 6 11 6 14a6 6 0 0012 0c0-3-2-6-6-11z"/></svg>',
        'dam' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 20h18M5 20V8l7-4 7 4v12M9 20v-5h6v5"/></svg>',
        'building' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18M5 21V7l8-4 6 3v15M9 10h.01M9 14h.01M9 18h.01M15 10h.01M15 14h.01M15 18h.01"/></svg>',
        'civil' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 20h20M4 20l4-10h8l4 10M8 10V6h8v4"/></svg>',
        'drill' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v6m-4 0h8l-2 10h-4L8 8zm4 10v4"/></svg>',
        'realestate' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10l9-7 9 7v10a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1z"/></svg>',
        'materials' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/><path d="M3.3 7L12 12l8.7-5M12 22V12"/></svg>',
        'equipment' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1 1 0 00.2 1.1l.1.1a2 2 0 01-2.8 2.8l-.1-.1a1 1 0 00-1.1-.2 1 1 0 00-.6.9V20a2 2 0 01-4 0v-.1a1 1 0 00-.7-.9 1 1 0 00-1.1.2l-.1.1a2 2 0 01-2.8-2.8l.1-.1a1 1 0 00.2-1.1 1 1 0 00-.9-.6H4a2 2 0 010-4h.1a1 1 0 00.9-.7 1 1 0 00-.2-1.1l-.1-.1a2 2 0 012.8-2.8l.1.1a1 1 0 001.1.2h.1a1 1 0 00.6-.9V4a2 2 0 014 0v.1a1 1 0 00.6.9 1 1 0 001.1-.2l.1-.1a2 2 0 012.8 2.8l-.1.1a1 1 0 00-.2 1.1v.1a1 1 0 00.9.6H20a2 2 0 010 4h-.1a1 1 0 00-.9.6z"/></svg>',
        'industrial' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21V9l6 3V9l6 3V4l6 3v14H3z"/></svg>',
        'urban' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 21V10l4-2v13m4 0V4l4 2v15m4 0V9l4 2v10"/></svg>',
        'planning' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h6M7 16h4"/></svg>',
        'feasibility' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5M8 11l2 2 4-4"/></svg>',
        'design' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 000-1.41l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/></svg>',
        'supervision' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>',
        'contract' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M9 15l2 2 4-4"/></svg>',
        'esia' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22c5-4 8-7.5 8-11a8 8 0 10-16 0c0 3.5 3 7 8 11z"/><path d="M8 11c1.5-2 2.5-2 4 0s2.5 2 4 0"/></svg>',
        'tourism' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 20h18M4 20l4-9 4 4 4-8 4 13"/></svg>',
        'resort' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 21V9a2 2 0 012-2h12a2 2 0 012 2v12M9 21v-5h6v5M8 11h.01M12 11h.01M16 11h.01"/></svg>',
        'convention' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>',
        'park' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22V12m0 0l5-5m-5 5L7 7m5 5a5 5 0 100-10 5 5 0 000 10z"/></svg>',
    ];
    return $icons[$name] ?? $icons['building'];
}

$areaIcons = [
    'occ' => ['road','water','dam','drill','building','civil'],
    'obm' => ['building','realestate','civil','materials','equipment','planning'],
    'walabu' => ['industrial','road','urban','building','dam','planning'],
    'eco' => ['feasibility','design','supervision','contract','urban','esia'],
    'ija' => ['tourism','resort','convention','realestate','park','tourism'],
];

$visuals = [
    'occ' => ['accent' => '#1d5a3e', 'soft' => '#e8f1eb', 'image' => '12/walmal-1024x576.webp', 'pattern' => 'infrastructure'],
    'obm' => ['accent' => '#7f5b1f', 'soft' => '#f5efe3', 'image' => '12/6.1-8.webp', 'pattern' => 'building'],
    'walabu' => ['accent' => '#0f766e', 'soft' => '#e6f3f1', 'image' => '12/Walabu-Kegna.jpg', 'pattern' => 'industrial'],
    'eco' => ['accent' => '#355d8a', 'soft' => '#e9f0f7', 'image' => '12/gololicha-2-1024x682.webp', 'pattern' => 'engineering'],
    'ija' => ['accent' => '#8a4b2a', 'soft' => '#f6ece5', 'image' => '09/wanchi-destination-1024x575.webp', 'pattern' => 'tourism'],
];

require __DIR__ . '/includes/header.php';
?>
<main id="main-content" class="subsidiaries-page">
  <section class="subsidiaries-hero">
    <div class="subsidiaries-hero-bg" aria-hidden="true"></div>
    <div class="container subsidiaries-hero-inner">
      <div class="subsidiaries-hero-copy">
        <span class="eyebrow">OUR SUBSIDIARIES</span>
        <h1>Five specialist organizations. Distinct expertise. Shared ambition.</h1>
        <p>Oromia Construction Group brings together five specialist organizations across construction, engineering, infrastructure, real estate, and tourism development. Each subsidiary has its own mandate, identity, and capabilities while contributing to a broader development ecosystem.</p>
        <div class="subsidiaries-hero-actions">
          <a class="btn" href="#subsidiary-directory">Explore subsidiaries <span aria-hidden="true">↓</span></a>
          <a class="btn btn-outline" href="contact.php">Contact OCG</a>
        </div>
      </div>
      <div class="subsidiaries-hero-aside" aria-hidden="true">
        <div class="subsidiaries-hero-panel">
          <div class="subsidiaries-hero-metric"><strong>5</strong><span>Specialist subsidiaries</span></div>
          <div class="subsidiaries-hero-metric"><strong>Distinct</strong><span>Brands and mandates</span></div>
          <div class="subsidiaries-hero-metric"><strong>Shared</strong><span>Development ambition</span></div>
        </div>
      </div>
    </div>
  </section>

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

  <section class="section subsidiaries-directory" id="subsidiary-directory">
    <div class="container">
      <div class="section-heading">
        <div>
          <span class="eyebrow">Subsidiary directory</span>
          <h2>Distinct organizations, clearly presented.</h2>
          <p>Each profile below prioritizes the subsidiary’s own identity, leadership context, areas of work, and capabilities. Historical or source-profile information is labeled where confirmation is required.</p>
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
              <p class="subsidiary-motto">“<?= e($sub['motto']) ?>”</p>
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
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
