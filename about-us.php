<?php
require_once __DIR__ . '/include/config.php';
$page_title = 'About Us | ' . WEBSITE_NAME;
$current_page = 'about-us';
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
        <h1>About <?php echo WEBSITE_NAME; ?></h1>
        <p class="sub_text">Independent trademark filing-support for classification and refiling needs.</p>
    </div>
</section>

<section>
    <div class="container">
        <div class="row">
            <div class="col-lg-4"><?php include __DIR__ . '/include/sidebar-nav.php'; ?></div>
            <div class="col-lg-8">
                <div class="shadow-lg about-us legal-content">
                    <h3>Who we are</h3>
                    <p><strong><?php echo LEGAL_ENTITY_NAME; ?></strong> operates <?php echo SITE_URL; ?> as an independent trademark document preparation and filing-support provider. We focus on helping customers with additional trademark classification review, classification amendment support where procedurally available, and trademark refiling preparation when a new or corrected filing is required.</p>

                    <h3>Law firm status</h3>
                    <p><strong>We are not a law firm.</strong> We do not provide legal advice, attorney representation, or guaranteed outcomes. If you need legal advice, you should consult a licensed attorney. Our services are limited to the preparation and filing-support scope described on our service pages.</p>

                    <h3>Our process</h3>
                    <ol class="service-feature-list">
                        <li><strong>Review</strong> — We review the information you provide about your trademark matter.</li>
                        <li><strong>Classification assessment</strong> — We assess classification wording and procedural options.</li>
                        <li><strong>Customer authorization</strong> — You confirm the service and authorize us to proceed.</li>
                        <li><strong>Preparation</strong> — We prepare amendment or refiling materials for your review.</li>
                        <li><strong>Filing support</strong> — Where applicable and authorized, we assist with filing-support steps.</li>
                        <li><strong>Delivery confirmation</strong> — Materials and confirmations are delivered electronically by email.</li>
                    </ol>

                    <h3>Business information</h3>
                    <p>
                        <strong>Legal entity:</strong> <?php echo LEGAL_ENTITY_NAME; ?><br>
                        <strong>Address:</strong> <?php echo ADDRESS; ?><br>
                        <strong>Phone:</strong> <a href="<?php echo PHONE_HREF; ?>"><?php echo PHONE; ?></a><br>
                        <strong>Email:</strong> <a href="<?php echo EMAIL_HREF; ?>"><?php echo EMAIL; ?></a><br>
                        <strong>Hours:</strong> <?php echo BUSINESS_HOURS; ?>
                    </p>

                    <?php include __DIR__ . '/include/disclaimer.php'; ?>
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
