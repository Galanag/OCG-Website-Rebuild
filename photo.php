<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Gallery';
$pageDescription = 'OCG project photographs, videos, and public documents.';
$heroTitle = 'Gallery & Media';
$heroEyebrow = 'News & Media';
$heroText = 'Visual highlights from OCG projects and corporate activities. Images shown are from published project/media records when available.';
$heroImage = '12/gololicha-2-1024x682.webp';
require __DIR__ . '/includes/header.php'; require __DIR__ . '/includes/page-hero.php';

$galleryProjects = ocg_api_content('projects', ['limit' => 12, 'sort' => '-publishedAt'])['items'] ?? [];
$photos = [];
foreach ($galleryProjects as $gp) {
    foreach (($gp['images'] ?? []) as $gi) {
        $url = ocg_media_url($gi['mediaAsset'] ?? null);
        if ($url) $photos[] = ['url' => $url, 'title' => $gi['altText'] ?: ($gp['title'] ?? 'OCG project image'), 'category' => $gp['category'] ?? 'Project'];
    }
    $cover = ocg_project_image($gp);
    if ($cover && !str_contains($cover, 'ocg-logo')) {
        $photos[] = ['url' => $cover, 'title' => $gp['title'] ?? 'OCG project', 'category' => $gp['category'] ?? 'Project'];
    }
}
$dedup = []; $final = [];
foreach ($photos as $ph) { if (isset($dedup[$ph['url']])) continue; $dedup[$ph['url']] = true; $final[] = $ph; }
$photos = array_slice($final, 0, 12);
?>
<main id="main-content">
  <?= ocg_page_nav(['photos'=>'Photos','videos'=>'Videos','documents'=>'Documents']) ?>
  <section class="section" id="photos"><div class="container">
    <div class="section-heading"><div><span class="eyebrow">Photo gallery</span><h2>Projects, places and progress.</h2><p>Only published OCG project/media images are shown. No unrelated stock images are presented as OCG projects.</p></div></div>
    <?php if ($photos): ?>
      <div class="gallery-grid">
        <?php foreach ($photos as $photo): ?>
          <figure class="gallery-item"><img src="<?= e($photo['url']) ?>" alt="<?= e($photo['title']) ?>" loading="lazy"><figcaption class="gallery-caption"><strong><?= e($photo['title']) ?></strong><span><?= e($photo['category']) ?></span></figcaption></figure>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state"><h2>Photo gallery will appear here when published</h2><p>Published project and media library images are currently unavailable. The gallery will automatically display approved project images once the CMS/API media is available.</p><a class="btn btn-outline" href="projects.php">View projects</a></div>
    <?php endif; ?>
  </div></section>

  <section class="section section-muted" id="videos"><div class="container">
    <div class="section-heading"><div><span class="eyebrow">Video library</span><h2>Approved video resources.</h2><p>Video content is published only when verified OCG media links or files are available.</p></div></div>
    <div class="empty-state"><h2>No public videos published yet</h2><p>When approved OCG video resources are available, they can be published through the CMS/media workflow. No placeholder or unrelated videos are shown.</p><a class="btn btn-outline" href="contact.php">Contact communications team</a></div>
  </div></section>

  <section class="section" id="documents"><div class="container">
    <div class="section-heading"><div><span class="eyebrow">Documents &amp; resources</span><h2>Public documents.</h2><p>Only approved public documents should be listed here. Private files are never exposed.</p></div></div>
    <div class="empty-state"><h2>No public documents published yet</h2><p>Approved annual reports, brochures, policies, or public notices will appear here after publication. Contact OCG if you need a specific public document.</p><a class="btn btn-outline" href="contact.php">Request information</a></div>
  </div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
