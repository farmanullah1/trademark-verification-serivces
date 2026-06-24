<?php
require_once __DIR__ . '/include/config.php';
$page_title = 'Additional Trademark Classification / Amendment | ' . WEBSITE_NAME;
$current_page = 'additional-classification';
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
        <h1>Additional Trademark Classification / Amendment</h1>
        <p class="sub_text">Preparation and submission support for adding one additional class to an existing trademark application where procedurally available.</p>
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
                        <h2 class="blue_text mb-2">$549 per class</h2>
                        <p class="fee-breakdown mb-0"><strong>Fee breakdown:</strong> $350 USPTO filing fee per class + $199 amendment/service preparation fee per class = $549 per class.</p>
                    </div>

                    <h3>What this service includes</h3>
                    <ul class="service-feature-list">
                        <li>Review of your existing trademark application</li>
                        <li>Identification of the additional class where procedurally available</li>
                        <li>Preparation of classification wording</li>
                        <li>Filing-support assistance for the amendment where allowed by USPTO procedure</li>
                    </ul>

                    <h3>What you must provide</h3>
                    <ul class="service-feature-list">
                        <li>Trademark serial number or application number</li>
                        <li>Description of goods or services for the additional class</li>
                        <li>Applicant details and contact information</li>
                        <li>Written authorization to proceed</li>
                    </ul>

                    <h3>Important limitations</h3>
                    <p>Additional classes may be added only where allowed by USPTO procedure and depending on the facts of your existing application. We do not guarantee that an amendment will be accepted or that any particular outcome will be achieved. USPTO filing fees are government fees and are separate from our service/preparation fees.</p>

                    <?php include __DIR__ . '/include/disclaimer.php'; ?>

                    <div class="mt-4">
                        <a href="contact-us" class="btn theme-btn btn-lg">Add Classification — Contact Us</a>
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
