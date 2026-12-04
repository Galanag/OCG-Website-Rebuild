<?php
require_once __DIR__ . '/includes/data.php';
$slug = isset($_GET['slug']) ? substr(trim((string)$_GET['slug']), 0, 240) : '';
$project = $slug ? ocg_api_item('projects', $slug) : null;
if (!$project) {
    http_response_code(404);
    $pageTitle = 'Project not found';
    $pageDescription = 'The requested project is not available.';
    require __DIR__ . '/includes/header.php';
    echo '<main id="main-content"><section class="section"><div class="container empty-state"><h1>Project not found</h1><p>This project may be unpublished, removed, or the address may be incorrect.</p><a class="btn" href="projects.php">Browse projects</a></div></section></main>';
    require __DIR__ . '/includes/footer.php';
    exit;
}
$status = (string)($project['status'] ?? 'PROPOSED');
$progress = max(0, min(100, (int)($project['progress'] ?? 0)));
$gallery = is_array($project['images'] ?? null) ? $project['images'] : [];
$history = is_array($project['statusHistory'] ?? null) ? $project['statusHistory'] : [];
$attachments = is_array($project['attachments'] ?? null) ? $project['attachments'] : [];
$pageTitle = (string)($project['title'] ?? 'Project');
$pageDescription = ocg_excerpt($project['shortDescription'] ?? $project['description'] ?? '', 180);
$canonicalUrl = base_url() . '/project-detail.php?slug=' . rawurlencode((string)($project['slug'] ?? $slug));
$related = ocg_api_content('projects', ['limit' => 6, 'category' => (string)($project['category'] ?? ''), 'sort' => '-publishedAt']);
$relatedItems = array_values(array_filter(is_array($related['items'] ?? null) ? $related['items'] : [], fn($it) => ($it['slug'] ?? '') !== ($project['slug'] ?? $slug)));
$relatedItems = array_slice($relatedItems, 0, 3);
require __DIR__ . '/includes/header.php';
$cover = ocg_project_image($project);
?>
<main id="main-content">
<section class="hero hero-inner-page" style="min-height:460px;background-image:linear-gradient(90deg,rgba(8,35,25,.94),rgba(18,59,43,.72)),url('<?= e($cover) ?>')">
  <div class="hero-inner container"><div class="hero-copy"><span class="eyebrow eyebrow-light"><?= e($project['category'] ?? 'Project') ?></span><h1><?= e($project['title']) ?></h1><p><?= e($project['shortDescription'] ?? ocg_excerpt($project['description'] ?? '', 180)) ?></p><div class="hero-actions"><span class="<?= ocg_status_class($status) ?>"><?= e(ocg_status_label($status)) ?></span><span class="hero-cta-note"><?= e($project['location'] ?? '') ?><?= !empty($project['region']) ? ', ' . e($project['region']) : '' ?></span></div></div></div>
</section>
<section class="section"><div class="container detail-layout">
  <article class="article-body">
    <nav class="breadcrumb" aria-label="Breadcrumb"><a href="index.php">Home</a> <span aria-hidden="true">/</span> <a href="projects.php">Projects</a> <span aria-hidden="true">/</span> <span aria-current="page"><?= e($project['title']) ?></span></nav>
    <span class="eyebrow">Project <?= e($project['reference'] ?? '') ?></span>
    <h2>Project overview</h2>
    <?php if (!empty($project['description'])): ?>
      <?= ocg_kses_post($project['description']) ?>
    <?php else: ?>
      <p>Detailed project description has not been published for this record.</p>
    <?php endif; ?>

    <?php if ($gallery): ?>
      <h2>Project gallery</h2>
      <div class="gallery-grid">
        <?php foreach ($gallery as $image): $media = $image['mediaAsset'] ?? null; $url = ocg_media_url($media); if (!$url) continue; ?>
          <a class="gallery-item" href="<?= e($url) ?>" target="_blank" rel="noopener"><img src="<?= e($url) ?>" alt="<?= e($image['altText'] ?? $project['title']) ?>" loading="lazy" width="1200" height="800"><span class="gallery-caption"><strong><?= e($image['caption'] ?? $project['title']) ?></strong></span></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ($attachments): ?>
      <h2>Project documents</h2>
      <div class="document-list">
        <?php foreach ($attachments as $att): $media = $att['mediaAsset'] ?? null; $url = ocg_media_url($media); if (!$url) continue; ?>
          <a class="document-card" href="<?= e($url) ?>" target="_blank" rel="noopener"><strong><?= e($media['originalName'] ?? 'Document') ?></strong><span><?= e($att['caption'] ?? 'Published attachment') ?></span></a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ($history): ?>
      <h2>Project updates &amp; timeline</h2>
      <div class="timeline-list">
        <?php foreach (array_slice($history, 0, 12) as $entry): ?>
          <article class="timeline-item">
            <div class="timeline-meta"><span><?= e(ocg_status_label($entry['newStatus'] ?? '')) ?></span><span><?= e(ocg_format_date($entry['changedAt'] ?? null, true)) ?></span></div>
            <?php if (!empty($entry['note'])): ?><p><?= e($entry['note']) ?></p><?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ($relatedItems): ?>
      <h2>Related projects</h2>
      <?= ocg_project_grid($relatedItems, 3) ?>
    <?php endif; ?>
  </article>

  <aside class="detail-sidebar">
    <div class="project-card-body"><span class="eyebrow">At a glance</span><h2>Project details</h2>
      <div class="stats-grid" style="grid-template-columns:1fr 1fr;gap:10px;margin:14px 0"><div><span class="eyebrow">Progress</span><strong><?= $progress ?>%</strong></div><div><span class="eyebrow">Status</span><strong><?= e(ocg_status_label($status)) ?></strong></div></div>
      <?= ocg_progress_bar($progress) ?>
      <div class="contact-list" style="margin-top:18px">
        <?php foreach (['Client'=>'client','Contractor'=>'contractor','Consultant'=>'consultant','Project manager'=>'projectManager','Funding source'=>'fundingSource','Contract type'=>'contractType','Location'=>'location','Region'=>'region','Country'=>'country'] as $label => $key): if (($project[$key] ?? null) === null || ($project[$key] ?? '') === '') continue; ?>
          <p><span><?= e($label) ?></span><strong><?= e((string)$project[$key]) ?></strong></p>
        <?php endforeach; ?>
        <?php foreach (['Start date'=>'startDate','Planned completion'=>'plannedCompletionDate','Actual completion'=>'actualCompletionDate','Published'=>'publishedAt','Updated'=>'updatedAt'] as $label => $key): $v = ocg_format_date($project[$key] ?? null); if ($v === '') continue; ?>
          <p><span><?= e($label) ?></span><strong><?= e($v) ?></strong></p>
        <?php endforeach; ?>
        <?php if (!empty($project['contractValue'])): ?><p><span>Contract value</span><strong><?= e(number_format((float)$project['contractValue'], 2)) ?> <?= e($project['currency'] ?? 'ETB') ?></strong></p><?php endif; ?>
      </div>
      <?php if (!empty($project['latitude']) && !empty($project['longitude'])): ?><a class="btn btn-outline" target="_blank" rel="noopener" href="https://www.openstreetmap.org/?mlat=<?= e($project['latitude']) ?>&mlon=<?= e($project['longitude']) ?>#map=13/<?= e($project['latitude']) ?>/<?= e($project['longitude']) ?>">View location ↗</a><?php endif; ?>
      <a class="btn btn-outline" href="projects.php" style="margin-top:10px">Back to all projects</a>
    </div>
  </aside>
</div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
