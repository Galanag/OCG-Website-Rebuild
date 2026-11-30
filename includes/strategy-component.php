<?php
/**
 * Shared Strategy component for OCG corporate strategy content.
 * Used by both about.php (unified page) and strategy.php (legacy route).
 *
 * @param array $options Optional rendering options:
 *   - 'standalone' => bool, whether this is a standalone page (adds section wrapper)
 *   - 'id_prefix' => string, prefix for section IDs (e.g., 'about-' for unified page)
 *   - 'include_hero' => bool, whether to include page hero (for standalone)
 */

$strategy_pillars = [
    [
        'title' => 'Digital Transformation & Innovation',
        'text' => "Deploying BIM, ERP engines, AI, drones, and GPS to create a synchronized 'field-to-office' digital nervous system."
    ],
    [
        'title' => 'Human Capital & Excellence',
        'text' => 'Bridging skill gaps in engineering, finance, green construction, and hospitality via leadership training and strict safety systems.'
    ],
    [
        'title' => 'Financial Growth & Sustainability',
        'text' => 'Strengthening cash flow, diversifying revenue streams, tightening claims control, and scaling Public-Private Partnerships (PPPs).'
    ],
    [
        'title' => 'Operational Excellence',
        'text' => 'Improving project speed and cost efficiency while upgrading testing laboratories and internal material manufacturing.'
    ],
    [
        'title' => 'Market Expansion & Partnerships',
        'text' => 'Exporting specialized expertise across East Africa, winning international bids, forming JVs, and monetizing real estate/tourism assets.'
    ],
    [
        'title' => 'Sustainable & Green Transformation',
        'text' => "Setting the 'Emerald Standard' via net-zero buildings, LEED developments, green concrete, renewable energy, and ESG compliance."
    ],
];

$revenue_enhancement = [
    'Market expansion into high-growth regional and international localities.',
    'Product innovation in modular and green construction.',
    'Scaled internal production of construction materials.',
    'Forging strategic joint ventures and investor partnerships.',
    'Cross-border expansion into East African infrastructure markets.',
    'Rigorous cost control, claims management, and operational efficiency.',
    'Heavy machinery fleet optimization to maximize utilization rates.',
];

$is_standalone = ($options['standalone'] ?? false);
$id_prefix = $options['id_prefix'] ?? '';
$include_hero = $options['include_hero'] ?? false;

$strategy_id = $id_prefix . 'strategy';
$pillars_id = $id_prefix . 'strategy-pillars';
$revenue_id = $id_prefix . 'strategy-revenue';

// Determine if we should render a section wrapper with ID
$has_section_wrapper = $is_standalone || $id_prefix !== '';

if ($is_standalone && $include_hero):
    // Hero is handled by the calling page
endif;
?>

<?php if ($has_section_wrapper): ?>
<section class="section strategy-section" id="<?= e($strategy_id) ?>">
    <div class="container">
<?php endif; ?>

    <?php if (!$is_standalone): ?>
    <div class="section-heading">
        <div>
            <span class="eyebrow">2019 (2026/2027) Outlook</span>
            <h2>Six Strategic Pillars for 2019 and Beyond</h2>
            <p>Transitioning from a traditional builder into a specialized, tech-forward regional powerhouse. This strategy is presented from the supplied source profile and should be confirmed before being treated as a current approved plan.</p>
        </div>
    </div>
    <?php endif; ?>

    <div class="strategy-grid" id="<?= e($pillars_id) ?>">
        <?php foreach ($strategy_pillars as $i => $p): ?>
            <article class="strategy-card">
                <span class="strategy-number"><?= e(str_pad((string)($i+1), 2, '0', STR_PAD_LEFT)) ?></span>
                <h3><?= e($p['title']) ?></span>
                <p><?= e($p['text']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>

<?php if ($has_section_wrapper): ?>
    </div>
</section>
<?php endif; ?>

<?php if ($has_section_wrapper): ?>
<section class="section strategy-section section-muted" id="<?= e($revenue_id) ?>">
    <div class="container">
<?php endif; ?>

    <?php if (!$is_standalone): ?>
    <div class="section-heading">
        <div>
            <span class="eyebrow">Financial strategy</span>
            <h2>8-Point Revenue & Margin Enhancement Strategy</h2>
            <p>The source PPT titles this as an eight-point strategy, but only seven numbered items are visible in the supplied presentation. The seven visible items are listed below; the missing eighth item requires official confirmation.</p>
        </div>
    </div>
    <?php endif; ?>

    <div class="strategy-grid" id="<?= e($revenue_id) ?>">
        <?php foreach ($revenue_enhancement as $i => $item): ?>
            <article class="strategy-card revenue-card">
                <span class="strategy-number"><?= e(str_pad((string)($i+1), 2, '0', STR_PAD_LEFT)) ?></span>
                <h3 style="margin-top:10px">Priority <?= e($i+1) ?></h3>
                <p><?= e($item) ?></p>
            </article>
        <?php endforeach; ?>
        <article class="strategy-card revenue-card" style="border-style:dashed">
            <div class="service-body">
                <span class="strategy-number">08</span>
                <h3 style="margin-top:10px">Missing source item</h3>
                <p>The eighth item is not visible in the supplied PPT. OCG confirmation is required before publishing an inferred or replacement item.</p>
            </div>
        </article>
    </div>

<?php if ($has_section_wrapper): ?>
    </div>
</section>
<?php endif; ?>