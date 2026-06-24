<?php
require_once __DIR__ . '/include/config.php';
$page_title = 'Trademark Refiling Support | ' . WEBSITE_NAME;
$current_page = 'trademark-refiling';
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
        <span class="section-badge">Service</span>
        <h1>Trademark Refiling</h1>
        <p class="sub_text">Preparation support for refiling a trademark application when a new application is required or recommended.</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <?php include __DIR__ . '/include/sidebar-nav.php'; ?>
            </div>
            <div class="col-lg-8">
                <div class="shadow-lg about-us legal-content">
                    <div class="pricing-highlight mb-4">
                        <h2 class="blue_text mb-2">$99 service fee + $350 USPTO filing fee per class</h2>
                        <p class="fee-breakdown mb-1"><strong>One-class total:</strong> $449</p>
                        <p class="fee-breakdown mb-0"><strong>Fee breakdown:</strong> $99 professional preparation/service fee + $350 USPTO filing fee per class. Each additional class adds $350 USPTO filing fee per class.</p>
                    </div>

                    <h3>When refiling may be needed</h3>
                    <p>Refiling means preparing a new or corrected filing when an existing application cannot be corrected, has been abandoned, needs a new basis, or requires a corrected classification strategy.</p>

                    <h3>What this service includes</h3>
                    <ul class="service-feature-list">
                        <li>Classification review for the refiling</li>
                        <li>Preparation of refiling materials for your review</li>
                        <li>Filing-support preparation when you authorize submission</li>
                        <li>Electronic delivery of prepared materials and confirmation</li>
                    </ul>

                    <h3>What you must provide</h3>
                    <ul class="service-feature-list">
                        <li>Prior trademark serial/application number (if applicable)</li>
                        <li>Applicant information and goods/services description</li>
                        <li>Authorization to proceed with preparation work</li>
                    </ul>

                    <h3>Important limitations</h3>
                    <p>We do not guarantee registration, approval, or any particular USPTO outcome. You are responsible for reviewing all prepared materials before submission. USPTO government fees are non-refundable once paid to the USPTO according to USPTO rules.</p>

                    <?php include __DIR__ . '/include/disclaimer.php'; ?>

                    <div class="mt-4">
                        <a href="contact-us" class="btn theme-btn btn-lg">Start Refiling — Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
<?php include __DIR__ . '/include/popup-form.php'; ?>
<?php include __DIR__ . '/include/scripts.php'; ?>
</body>
</html>
