<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? SITE_NAME;
$pageDescription = $pageDescription ?? SITE_TAGLINE;
$bodyClass = $bodyClass ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#123b2b">
  <meta name="description" content="<?= e($pageDescription) ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
  <meta property="og:title" content="<?= e($pageTitle) ?> | <?= e(SITE_SHORT_NAME) ?>">
  <meta property="og:description" content="<?= e($pageDescription) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($pageTitle) ?> | <?= e(SITE_SHORT_NAME) ?>">
  <meta name="twitter:description" content="<?= e($pageDescription) ?>">
  <?php $canonical = $canonicalUrl ?? (function_exists('base_url') ? rtrim(base_url(), '/') . '/' . ltrim(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: current_file(), '/') : ''); if ($canonical): ?><link rel="canonical" href="<?= e($canonical) ?>"><?php endif; ?>
  <meta name="robots" content="index,follow">
  <title><?= e($pageTitle) ?> | <?= e(SITE_SHORT_NAME) ?></title>
  <link rel="icon" href="<?= e(base_url()) ?>/assets/img/ocg-logo.png" type="image/png">

  <link rel="preconnect" href="https://ocg.gov.et" crossorigin>
  <link rel="preconnect" href="https://ocg.ijadevelopers.com" crossorigin>
  <link rel="stylesheet" href="assets/css/site.css">
  <script src="assets/js/app.js" defer></script>
</head>
<body class="<?= e($bodyClass) ?>">
<a class="skip-link" href="#main-content">Skip to content</a>
<div class="topbar">
  <div class="container topbar-inner">
    <span><span class="topbar-dot"></span><?= e(SITE_ADDRESS) ?></span>
    <a href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>
  </div>
</div>
<header class="site-header" data-header>
  <div class="container header-inner">
    <a class="brand" href="index.php" aria-label="OCG home"><img src="<?= e(base_url()) ?>/assets/img/ocg-logo.png" alt="Oro-Construction Group" width="200" height="67" decoding="async"></a>
    <button class="menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="primary-navigation"><span></span><span></span><span></span><b class="sr-only">Toggle navigation</b></button>
    <nav class="primary-nav" id="primary-navigation" data-navigation aria-label="Primary navigation">
      <a class="nav-link <?= nav_is_active(['index.php']) ? 'active' : '' ?>" href="index.php">Home</a>
      <div class="nav-dropdown" data-dropdown>
        <button class="nav-link nav-dropdown-trigger <?= nav_is_active(['about.php','vision-mission.php','subsidiaries.php','financial-performance.php','leadership.php','strategy.php']) ? 'active' : '' ?>" type="button" aria-expanded="false" aria-haspopup="true" aria-controls="about-ocg-dropdown" data-dropdown-toggle>About OCG <span class="chevron" aria-hidden="true">⌄</span></button>
        <div class="dropdown-panel" id="about-ocg-dropdown" role="menu">
          <a role="menuitem" href="about.php#overview">Overview</a>
          <a role="menuitem" href="about.php#group-profile">Group Profile</a>
          <a role="menuitem" href="about.php#subsidiaries">Our Subsidiaries</a>
          <a role="menuitem" href="about.php#leadership">Leadership</a>
          <!-- <a role="menuitem" href="about.php#strategy">Strategy</a> -->
          <a role="menuitem" href="about.php#capabilities">Capabilities</a>
          <!-- <a role="menuitem" href="about.php#commitment">Contact</a> -->
        </div>
      </div>
      <a class="nav-link <?= nav_is_active(['services.php','services-projects.php','why-choose-us.php']) ? 'active' : '' ?>" href="services.php">Services</a>
      <a class="nav-link <?= nav_is_active(['projects.php','project-detail.php']) ? 'active' : '' ?>" href="projects.php">Projects</a>
      <div class="nav-dropdown" data-dropdown>
        <button class="nav-link nav-dropdown-trigger <?= nav_is_active(['news.php','news-detail.php','announcements.php','announcement-detail.php','events.php','event-detail.php','photo.php','gallery.php','video.php','documents.php']) ? 'active' : '' ?>" type="button" aria-expanded="false" aria-haspopup="true" aria-controls="news-media-dropdown" data-dropdown-toggle>News & Media <span class="chevron" aria-hidden="true">⌄</span></button>
        <div class="dropdown-panel" id="news-media-dropdown" role="menu">
          <a role="menuitem" href="news.php">News</a>
          <a role="menuitem" href="announcements.php">Announcements</a>
          <a role="menuitem" href="events.php">Events</a>
          <a role="menuitem" href="photo.php">Gallery</a>
          <a role="menuitem" href="video.php">Videos</a>
          <a role="menuitem" href="documents.php">Documents</a>
        </div>
      </div>
      <div class="nav-dropdown" data-dropdown>
        <button class="nav-link nav-dropdown-trigger <?= nav_is_active(['tenders.php','vacancies.php','partner.php']) ? 'active' : '' ?>" type="button" aria-expanded="false" aria-haspopup="true" aria-controls="opportunities-dropdown" data-dropdown-toggle>Opportunities <span class="chevron" aria-hidden="true">⌄</span></button>
        <div class="dropdown-panel" id="opportunities-dropdown" role="menu">
          <a role="menuitem" href="tenders.php">Tenders</a>
          <a role="menuitem" href="vacancies.php">Vacancies</a>
          <a role="menuitem" href="partner.php">Partnerships</a>
        </div>
      </div>
      <a class="nav-link <?= nav_is_active(['contact.php']) ? 'active' : '' ?>" href="contact.php">Contact</a>
      <a class="nav-cta" href="partner.php">Partner with us <span aria-hidden="true">↗</span></a>
    </nav>
  </div>
</header>
<?php render_flash(); ?>