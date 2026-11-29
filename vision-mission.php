<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Vision & Mission';
$pageDescription = 'OCG vision, mission, and ten core values.';
$heroTitle = 'Vision, Mission & Values';
$heroEyebrow = 'About OCG';
$heroText = 'The principles guiding Oro-Construction Group’s strategy, delivery, and long-term commitment to communities.';
$heroImage = '12/6.1-8.webp';
require __DIR__ . '/includes/header.php'; require __DIR__ . '/includes/page-hero.php';
$values = ocg_corporate_metadata('about', 'values')['values'] ?? [];
?>
<main id="main-content">
  <section class="section"><div class="container mission-grid">
    <article class="mission-card"><span class="eyebrow">Our vision</span><h2>East Africa’s premier green infrastructure and development group.</h2><?= ocg_kses_post(ocg_page_section('about','vision',['content'=>''])['content'] ?? '') ?></article>
    <article class="mission-card"><span class="eyebrow">Our mission</span><h2>Affordable, accessible, green, value-driven solutions.</h2><?= ocg_kses_post(ocg_page_section('about','mission',['content'=>''])['content'] ?? '') ?></article>
  </div></section>
  <section class="section section-muted" id="values"><div class="container">
    <div class="section-heading"><div><span class="eyebrow">Core values</span><h2>Ten values that shape OCG delivery.</h2><p>These values are drawn from the OCG company profile and guide decisions across subsidiaries and projects.</p></div></div>
    <?php
    $valueDescriptions = [
      'Green Stewardship' => 'Championing eco-friendly design and climate resilience.',
      'Accountability' => 'Delivering transparent, measurable stakeholder results.',
      'Professionalism' => 'Upholding global engineering and business standards.',
      'Ethics & Compliance' => 'Operating with strict integrity and regulatory rigor.',
      'Excellence' => 'Pursuing superior craftsmanship on every project.',
      'Resilience' => 'Overcoming market headwinds through agility.',
      'Innovation' => 'Leveraging BIM, AI, ERP, and modern construction tech.',
      'Collaboration' => 'Maximizing cross-subsidiary and partner synergy.',
      'Leadership' => 'Setting regional benchmarks in infrastructure delivery.',
      'Value for Money' => 'Optimizing costs without compromising quality.',
    ];
    ?>
    <div class="values-list">
      <?php if ($values): foreach ($values as $i => $value): $desc = $valueDescriptions[$value] ?? ''; ?>
        <article class="value-light"><span class="eyebrow"><?= e(str_pad((string)($i+1),2,'0',STR_PAD_LEFT)) ?></span><strong><?= e($value) ?></strong><?php if ($desc): ?><p style="margin-top:8px;color:var(--muted);font-size:14px"><?= e($desc) ?></p><?php endif; ?></article>
      <?php endforeach; else: foreach ($valueDescriptions as $i => $desc): static $idx=0; $idx++; ?>
        <article class="value-light"><span class="eyebrow"><?= e(str_pad((string)$idx,2,'0',STR_PAD_LEFT)) ?></span><strong><?= e($i) ?></strong><p style="margin-top:8px;color:var(--muted);font-size:14px"><?= e($desc) ?></p></article>
      <?php endforeach; endif; ?>
    </div>
  </div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
