<?php
require_once __DIR__ . '/include/config.php';
$page_title = 'Refund Policy | ' . WEBSITE_NAME;
$current_page = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/include/head.php'; ?>
</head>
<body>
<?php include __DIR__ . '/include/header.php'; ?>

<section class="page-hero">
    <div class="container">
        <h1>Refund Policy</h1>
        <p class="sub_text">Last updated: <?php echo date('F j, Y'); ?></p>
    </div>
</section>

<section>
    <div class="container">
        <div class="row">
            <div class="col-lg-4"><?php include __DIR__ . '/include/sidebar-nav.php'; ?></div>
            <div class="col-lg-8">
                <div class="shadow-lg about-us legal-content">
                    <h3>1. Overview</h3>
                    <p>This Refund Policy applies to services purchased from <?php echo LEGAL_ENTITY_NAME; ?> through <?php echo SITE_URL; ?>. Our services include additional trademark classification/amendment support and trademark refiling preparation support.</p>

                    <h3>2. Service fees vs. USPTO fees</h3>
                    <p>Our disclosed service/preparation fees are separate from USPTO government filing fees. USPTO fees are paid for trademark filings with the United States Patent and Trademark Office. Once USPTO fees are submitted to the USPTO, they are generally non-refundable under USPTO rules.</p>

                    <h3>3. Refund eligibility before work begins</h3>
                    <p>If you cancel before we begin preparation work on your order, you may be eligible for a refund of our service fee, minus any third-party costs already incurred on your behalf. Contact us at <a href="<?php echo EMAIL_HREF; ?>"><?php echo EMAIL; ?></a> to request cancellation.</p>

                    <h3>4. After preparation or filing has begun</h3>
                    <p>Once document preparation, review, or filing-support work has started, service fees may be non-refundable depending on the work performed. If materials have been prepared, filed, or submitted on your authorization, refunds may be limited or unavailable.</p>

                    <h3>5. How to request a refund or cancellation</h3>
                    <p>Email <a href="<?php echo EMAIL_HREF; ?>"><?php echo EMAIL; ?></a> or call <?php echo PHONE; ?> with your name, order reference (if available), trademark serial/application number, and reason for the request. We will respond within 1–2 business days.</p>

                    <h3>6. Chargebacks</h3>
                    <p>Please contact us before initiating a chargeback so we can resolve your concern. Unauthorized chargebacks for completed services may be disputed with supporting documentation.</p>

                    <?php include __DIR__ . '/include/disclaimer.php'; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
<?php include __DIR__ . '/include/scripts.php'; ?>
</body>
</html>
