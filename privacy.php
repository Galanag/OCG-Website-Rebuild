<?php
$pageTitle = 'Website Privacy Notice';
$pageDescription = 'How OCG website contact, partnership and feedback submissions are handled.';
$heroTitle = 'Website Privacy Notice';
$heroEyebrow = 'Privacy';
$heroText = 'This notice explains how information submitted through the OCG website is handled. It should be reviewed by OCG before production launch.';
$heroImage = '12/6.1-8.webp';
require __DIR__ . '/includes/header.php'; require __DIR__ . '/includes/page-hero.php';
?>
<main id="main-content">
  <section class="section"><div class="container article-body" style="max-width:860px">
    <div class="notice notice-error" style="margin-bottom:24px"><strong>Draft notice for review.</strong> OCG should confirm this text matches its actual data-handling practices, retention periods, access roles, and applicable legal requirements before public launch.</div>
    <h2>Information collected</h2>
    <p>When you use OCG website forms, we may collect information you choose to provide, such as name, organization, email address, phone number, subject, message, and optional attachments for partnership enquiries.</p>
    <h2>How information is used</h2>
    <p>Submitted information is used to respond to enquiries, review partnership proposals, process feedback/survey responses, and improve public communication. Do not submit passwords, payment card data, or highly sensitive personal information through public forms.</p>
    <h2>Attachments and storage</h2>
    <p>Optional partnership attachments are handled by the configured backend/storage service and should be restricted to authorized OCG personnel. Public website visitors should not have direct access to private submission files.</p>
    <h2>Retention and access</h2>
    <p>OCG should retain submissions only as long as needed for the stated purpose and approved organizational policy. Final retention periods, backup handling, and authorized access roles must be confirmed by OCG.</p>
    <h2>Contact</h2>
    <p>For privacy-related questions about a website submission, contact <a class="text-link" href="mailto:<?= e(SITE_EMAIL) ?>"><?= e(SITE_EMAIL) ?></a>.</p>
  </div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
