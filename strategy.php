<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Corporate Strategy';
$pageDescription = 'OCG 2019 (2026/2027) strategic outlook: six strategic pillars and revenue/margin enhancement priorities from the official company profile.';
$heroTitle = 'Corporate Strategy';
$heroEyebrow = 'Strategic direction';
$heroText = 'Six strategic pillars and revenue enhancement priorities guiding OCG’s transition into a specialized, tech-forward regional powerhouse. Source-period strategy is labeled for confirmation.';
$heroImage = '12/photo_2025-12-17_14-55-02-1024x768.webp';
require __DIR__ . '/includes/header.php'; require __DIR__ . '/includes/page-hero.php';
$pillars = [
  ['title'=>'Digital Transformation & Innovation','text'=>"Deploying BIM, ERP engines, AI, drones, and GPS to create a synchronized 'field-to-office' digital nervous system."],
  ['title'=>'Human Capital & Excellence','text'=>'Bridging skill gaps in engineering, finance, green construction, and hospitality via leadership training and strict safety systems.'],
  ['title'=>'Financial Growth & Sustainability','text'=>'Strengthening cash flow, diversifying revenue streams, tightening claims control, and scaling Public-Private Partnerships (PPPs).'],
  ['title'=>'Operational Excellence','text'=>'Improving project speed and cost efficiency while upgrading testing laboratories and internal material manufacturing.'],
  ['title'=>'Market Expansion & Partnerships','text'=>'Exporting specialized expertise across East Africa, winning international bids, forming JVs, and monetizing real estate/tourism assets.'],
  ['title'=>'Sustainable & Green Transformation','text'=>"Setting the 'Emerald Standard' via net-zero buildings, LEED developments, green concrete, renewable energy, and ESG compliance."],
];
$revenue = [
  'Market expansion into high-growth regional and international localities.',
  'Product innovation in modular and green construction.',
  'Scaled internal production of construction materials.',
  'Forging strategic joint ventures and investor partnerships.',
  'Cross-border expansion into East African infrastructure markets.',
  'Rigorous cost control, claims management, and operational efficiency.',
  'Heavy machinery fleet optimization to maximize utilization rates.',
];
?>
<main id="main-content">
  <section class="section"><div class="container">
    <div class="section-heading"><div><span class="eyebrow">2019 (2026/2027) Outlook</span><h2>Six Strategic Pillars for 2019 and Beyond</h2><p>Transitioning from a traditional builder into a specialized, tech-forward regional powerhouse. This strategy is presented from the supplied source profile and should be confirmed before being treated as a current approved plan.</p></div></div>
    <div class="strategy-grid">
      <?php foreach ($pillars as $i => $p): ?>
        <article class="strategy-card"><span class="strategy-number"><?= e(str_pad((string)($i+1),2,'0',STR_PAD_LEFT)) ?></span><h3><?= e($p['title']) ?></h3><p><?= e($p['text']) ?></p></article>
      <?php endforeach; ?>
    </div>
  </div></section>

  <section class="section section-muted"><div class="container">
    <div class="section-heading"><div><span class="eyebrow">Financial strategy</span><h2>8-Point Revenue &amp; Margin Enhancement Strategy</h2><p>The source PPT titles this as an eight-point strategy, but only seven numbered items are visible in the supplied presentation. The seven visible items are listed below; the missing eighth item requires official confirmation.</p></div></div>
    <div class="cards-grid">
      <?php foreach ($revenue as $i => $item): ?>
        <article class="service-card"><div class="service-body"><span class="service-no"><?= e(str_pad((string)($i+1),2,'0',STR_PAD_LEFT)) ?></span><h3 style="margin-top:10px">Priority <?= e($i+1) ?></h3><p><?= e($item) ?></p></div></article>
      <?php endforeach; ?>
      <article class="service-card" style="border-style:dashed"><div class="service-body"><span class="service-no">08</span><h3 style="margin-top:10px">Missing source item</h3><p>The eighth item is not visible in the supplied PPT. OCG confirmation is required before publishing an inferred or replacement item.</p></div></article>
    </div>
  </div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
