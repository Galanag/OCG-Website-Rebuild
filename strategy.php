<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Corporate Strategy';
$pageDescription = 'OCG 2019 (2026/2027) strategic outlook: six strategic pillars and revenue/margin enhancement priorities from the official company profile.';
$heroTitle = 'Corporate Strategy';
$heroEyebrow = 'Strategic direction';
$heroText = 'Six strategic pillars and revenue enhancement priorities guiding OCG\'s transition into a specialized, tech-forward regional powerhouse. Source-period strategy is labeled for confirmation.';
$heroImage = '12/photo_2025-12-17_14-55-02-1024x768.webp';
$canonicalUrl = base_url() . '/about.php#strategy';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/page-hero.php';

// Render the shared strategy component as a standalone page
$options = [
    'standalone' => true,
    'id_prefix' => '',
    'include_hero' => false,
];
require __DIR__ . '/includes/strategy-component.php';
?>
<?php require __DIR__ . '/includes/footer.php'; ?>