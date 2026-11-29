<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Financial Performance & Outlook';
$pageDescription = 'OCG historical financial performance, active backlog and 2019 (2026/2027) strategic targets, clearly labelled by reporting period.';
$heroTitle = 'Financial Performance'; $heroEyebrow = 'Capital strength & outlook'; $heroText = 'Historical results, reported backlog and forward-looking 2019 (2026/2027) targets are presented separately.'; $heroImage = '12/walmal-1024x576.webp';
require __DIR__ . '/includes/header.php'; require __DIR__ . '/includes/page-hero.php';
$historical = ocg_corporate_metadata('financial', 'historical');
$targets = ocg_corporate_metadata('financial', 'targets');
$outlook = ocg_corporate_metadata('financial', 'outlook');
?>
<main id="main-content">
  <section class="section"><div class="container">
    <div class="notice notice-error" style="margin-bottom:24px"><strong>Source-period financial data.</strong> Figures below are from the supplied OCG company profile PPT (2019 / 2026-2027 outlook). Actuals, projections, and targets are labeled separately and require official confirmation before external use.</div>
    <div class="section-heading"><div><span class="eyebrow">Revenue trajectory</span><h2>Consolidated revenue (ETB)</h2></div></div>
    <div style="overflow-x:auto"><table style="width:100%;border-collapse:collapse;font-size:14px;margin-bottom:28px">
      <thead><tr style="background:var(--green);color:#fff"><th style="padding:12px;text-align:left">Period</th><th style="padding:12px;text-align:left">Revenue</th><th style="padding:12px;text-align:left">Status</th><th style="padding:12px;text-align:left">Notes</th></tr></thead>
      <tbody>
        <tr><td style="padding:10px;border-bottom:1px solid var(--line)">2016</td><td style="padding:10px;border-bottom:1px solid var(--line)">14.8B ETB</td><td style="padding:10px;border-bottom:1px solid var(--line)">Historical actual</td><td style="padding:10px;border-bottom:1px solid var(--line)">Foundation growth phase</td></tr>
        <tr><td style="padding:10px;border-bottom:1px solid var(--line)">2017</td><td style="padding:10px;border-bottom:1px solid var(--line)">23.2B ETB</td><td style="padding:10px;border-bottom:1px solid var(--line)">Historical actual</td><td style="padding:10px;border-bottom:1px solid var(--line)">+56.8% YoY expansion</td></tr>
        <tr><td style="padding:10px;border-bottom:1px solid var(--line)">2018</td><td style="padding:10px;border-bottom:1px solid var(--line)">31.9B+ ETB</td><td style="padding:10px;border-bottom:1px solid var(--line)">Historical actual</td><td style="padding:10px;border-bottom:1px solid var(--line)">Beat 30.6B target (+40.5% YoY)</td></tr>
        <tr><td style="padding:10px;border-bottom:1px solid var(--line)">2019 (2026/2027) Plan</td><td style="padding:10px;border-bottom:1px solid var(--line)">39.32B ETB</td><td style="padding:10px;border-bottom:1px solid var(--line)">Strategic target</td><td style="padding:10px;border-bottom:1px solid var(--line)">Projected +23.3% growth; not achieved result</td></tr>
      </tbody>
    </table></div>

    <div class="split-grid">
      <div>
        <span class="eyebrow">Asset expansion</span>
        <h2>Total assets (2015–2018)</h2>
        <table style="width:100%;border-collapse:collapse;font-size:14px">
          <tbody>
            <tr><td style="padding:10px;border-bottom:1px solid var(--line)">2015</td><td style="padding:10px;border-bottom:1px solid var(--line)"><strong>25.13B ETB</strong></td><td style="padding:10px;border-bottom:1px solid var(--line)">Historical</td></tr>
            <tr><td style="padding:10px;border-bottom:1px solid var(--line)">2016</td><td style="padding:10px;border-bottom:1px solid var(--line)"><strong>29.10B ETB</strong></td><td style="padding:10px;border-bottom:1px solid var(--line)">+15.8%</td></tr>
            <tr><td style="padding:10px;border-bottom:1px solid var(--line)">2017</td><td style="padding:10px;border-bottom:1px solid var(--line)"><strong>35.90B ETB</strong></td><td style="padding:10px;border-bottom:1px solid var(--line)">+23.4%</td></tr>
            <tr><td style="padding:10px;border-bottom:1px solid var(--line)">2018</td><td style="padding:10px;border-bottom:1px solid var(--line)"><strong>44.40B ETB</strong></td><td style="padding:10px;border-bottom:1px solid var(--line)">Projected (+23.7%)</td></tr>
          </tbody>
        </table>
      </div>
      <div>
        <span class="eyebrow">Profitability</span>
        <h2>2018 profitability (historical)</h2>
        <div class="financial-grid" style="grid-template-columns:1fr 1fr">
          <div class="financial-card historical"><span>Gross profit</span><strong>5.88B ETB</strong></div>
          <div class="financial-card historical"><span>Net profit</span><strong>2.85B ETB</strong></div>
          <div class="financial-card historical"><span>Gross margin</span><strong>15.35%</strong></div>
          <div class="financial-card target"><span>2019 GP target</span><strong>7.07B ETB</strong></div>
        </div>
        <p class="notice-legal">Profitability discipline: maintained a healthy 15.35% gross profit margin while scaling net profit to 2.85 billion Birr in 2018 (source profile).</p>
      </div>
    </div>
  </div></section>

  <section class="section section-muted"><div class="container">
    <div class="section-heading"><div><span class="eyebrow">Strategy</span><h2>8-Point Revenue &amp; Margin Enhancement Strategy</h2><p>The source PPT titles this as an eight-point strategy, but only seven numbered items are visible. The missing eighth item is documented below and requires OCG confirmation.</p></div></div>
    <ol class="check-list" style="max-width:900px">
      <li>Market expansion into high-growth regional and international localities.</li>
      <li>Product innovation in modular and green construction.</li>
      <li>Scaled internal production of construction materials.</li>
      <li>Forging strategic joint ventures and investor partnerships.</li>
      <li>Cross-border expansion into East African infrastructure markets.</li>
      <li>Rigorous cost control, claims management, and operational efficiency.</li>
      <li>Heavy machinery fleet optimization to maximize utilization rates.</li>
      <li><strong>Missing 8th item (source gap):</strong> Not visible in the supplied PPT; requires official confirmation before publication.</li>
    </ol>
  </div></section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
