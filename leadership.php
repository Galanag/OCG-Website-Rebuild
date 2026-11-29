<?php
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Leadership & Governance';
$pageDescription = 'OCG executive leadership hierarchy and Board of Directors, presented with verified source context and confirmation notes.';
$heroTitle = 'Leadership with Vision. Excellence in Execution.';
$heroEyebrow = 'OUR LEADERSHIP';
$heroText = 'OCG leadership guides strategic direction, operational discipline, and responsible delivery across construction, engineering, infrastructure, real estate, and development activities.';
$heroImage = '12/6.1-8.webp';
$bodyClass = 'page-leadership';

$leadershipData = $leadership ?? ['executives' => [], 'board' => [], 'reporting_note' => ''];
$executives = is_array($leadershipData['executives'] ?? null) ? $leadershipData['executives'] : [];
$boardMembers = is_array($leadershipData['board'] ?? null) ? $leadershipData['board'] : [];
$reportingNote = (string)($leadershipData['reporting_note'] ?? '');
$ceo = $executives[0] ?? null;
$deputies = array_values(array_filter($executives, static fn($p) => ($p['level'] ?? '') === 'deputy'));

// Uses shared helpers from includes/components.php: ocg_profile_initials(), ocg_leadership_card(), ocg_board_card()


function ocg_profile_payload(array $profile, string $group): array {
    $portrait = (string)($profile['portrait'] ?? '');
    return [
        'id' => (string)($profile['id'] ?? ''),
        'name' => (string)($profile['name'] ?? ''),
        'role' => (string)($profile['role'] ?? ''),
        'bio' => (string)($profile['bio'] ?? ''),
        'portrait' => $portrait !== '' ? base_url() . '/' . ltrim($portrait, '/') : '',
        'portraitNote' => (string)($profile['portrait_note'] ?? ''),
        'verification' => (string)($profile['verification'] ?? ''),
        'source' => (string)($profile['source'] ?? ''),
        'group' => $group,
    ];
}

$profilePayload = [];
foreach ($executives as $p) { $payload = ocg_profile_payload($p, 'Executive Leadership'); $profilePayload[$payload['id']] = $payload; }
foreach ($boardMembers as $p) { $payload = ocg_profile_payload($p, 'Board of Directors'); $profilePayload[$payload['id']] = $payload; }

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/page-hero.php';
?>
<main id="main-content" class="leadership-page" data-leadership-page>
  <section class="section leadership-intro-nav">
    <div class="container leadership-intro-grid">
      <div>
        <span class="eyebrow">Leadership overview</span>
        <h2>Governance oversight and executive management, presented clearly.</h2>
        <p>This page separates executive leadership from the Board of Directors. Executive reporting relationships shown are based on the supplied OCG company profile and are labeled where confirmation is required. Board members are presented as an independent governance body, not as part of the executive reporting chain.</p>
        <div class="hero-actions" style="margin-top:20px">
          <a class="btn" href="#executive-leadership">Executive Leadership</a>
          <a class="btn btn-outline" href="#board">Board of Directors</a>
          <a class="btn btn-outline" href="#org-structure">Organizational Structure</a>
        </div>
      </div>
      <aside class="about-callout leadership-callout">
        <strong>Verification note</strong>
        <p>Names, titles, and reporting relationships are sourced from the supplied OCG profile/PDF and current repository leadership data. Current appointments, official titles, biographies, and portrait identities require official OCG confirmation before external publication as final corporate facts.</p>
      </aside>
    </div>
  </section>

  <section class="section section-muted" id="org-structure">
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
  </section>

  <section class="section" id="executive-leadership">
    <div class="container">
      <div class="section-heading"><div><span class="eyebrow">Executive Leadership</span><h2>Group executive management</h2><p>Executive profiles below reflect the leadership entries currently represented in source/profile data. Detailed biographies and portrait identities should be confirmed by OCG.</p></div></div>
      <div class="leadership-cards-grid">
        <?php foreach ($executives as $person): ?>
          <?= ocg_leadership_card($person, 'Executive Leadership', ($person['level'] ?? '') === 'ceo') ?>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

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

  <section class="section" id="governance">
    <div class="container">
      <div class="section-heading"><div><span class="eyebrow">Governance &amp; accountability</span><h2>Distinct roles, aligned responsibility</h2><p>OCG’s source profile describes a dual-tier structure that balances strategic oversight with operational execution. This page presents governance and executive management as related but distinct functions.</p></div></div>
      <div class="about-two-col">
        <article class="about-panel"><h3>Board oversight</h3><p>The Board of Directors provides governance oversight at group level. Public information shown here is limited to names and titles reported in the supplied profile and should be confirmed before external publication.</p></article>
        <article class="about-panel"><h3>Executive management</h3><p>Executive leadership is responsible for day-to-day strategic direction and operational execution within the reported structure. Reporting lines shown are limited to relationships supported by the supplied profile.</p></article>
      </div>
    </div>
  </section>

  <section class="section section-dark about-commitment">
    <div class="container">
      <div class="section-heading"><div><span class="eyebrow eyebrow-light">Continue exploring OCG</span><h2>Leadership guiding integrated delivery.</h2><p style="color:#d7e5dc;max-width:760px">Learn more about OCG’s group profile, subsidiaries, project delivery, and contact channels.</p></div></div>
      <div class="cta-band-actions" style="margin-top:8px">
        <a class="btn btn-light" href="about.php">About OCG <span aria-hidden="true">→</span></a>
        <a class="btn" href="subsidiaries.php" style="background:transparent;border-color:rgba(255,255,255,.5);color:#fff">Our subsidiaries</a>
        <a class="btn" href="projects.php" style="background:transparent;border-color:rgba(255,255,255,.5);color:#fff">Our projects</a>
        <a class="btn" href="contact.php" style="background:transparent;border-color:rgba(255,255,255,.5);color:#fff">Contact us</a>
      </div>
    </div>
  </section>

  <div class="leader-modal" data-leader-modal hidden aria-hidden="true">
    <div class="leader-modal-backdrop" data-leader-modal-close></div>
    <div class="leader-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="leader-modal-title">
      <button type="button" class="leader-modal-close" data-leader-modal-close aria-label="Close profile dialog">×</button>
      <div class="leader-modal-body">
        <div class="leader-modal-media" data-leader-modal-media></div>
        <div class="leader-modal-content">
          <p class="eyebrow" data-leader-modal-group></p>
          <h2 id="leader-modal-title" data-leader-modal-name></h2>
          <p class="leader-modal-role" data-leader-modal-role></p>
          <p data-leader-modal-bio></p>
          <dl class="leader-modal-meta">
            <div><dt>Verification</dt><dd data-leader-modal-verification></dd></div>
            <div><dt>Source</dt><dd data-leader-modal-source></dd></div>
            <div><dt>Portrait note</dt><dd data-leader-modal-portrait-note></dd></div>
          </dl>
        </div>
      </div>
    </div>
  </div>

  <script type="application/json" id="leadership-profile-data"><?= json_encode($profilePayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
