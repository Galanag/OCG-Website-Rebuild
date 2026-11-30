<?php
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Subsidiaries';
$pageDescription = 'Explore OCG\'s five specialist subsidiary organizations: Oromia Construction Corporation, OBM Construction Share Company, Walabu Construction Share Company, Engineering Corporation of Oromia, and IJA Developers.';
$bodyClass = 'page-subsidiaries';
$canonicalUrl = base_url() . '/subsidiaries.php';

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
