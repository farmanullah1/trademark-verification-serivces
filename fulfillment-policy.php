<?php
require_once __DIR__ . '/include/config.php';
$page_title = 'Fulfillment & Delivery Policy | ' . WEBSITE_NAME;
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
        <h1>Fulfillment &amp; Delivery Policy</h1>
        <p class="sub_text">Last updated: <?php echo date('F j, Y'); ?></p>
    </div>
</section>

<section>
    <div class="container">
        <div class="row">
            <div class="col-lg-4"><?php include __DIR__ . '/include/sidebar-nav.php'; ?></div>
            <div class="col-lg-8">
                <div class="shadow-lg about-us legal-content">
                    <h3>1. Electronic delivery</h3>
                    <p>Services are delivered electronically by email to the address you provide at checkout or on your contact form. If a customer dashboard is available, copies may also be provided there.</p>

                    <h3>2. What you receive</h3>
                    <ul class="service-feature-list">
                        <li>Classification review summary (where applicable)</li>
                        <li>Prepared amendment or refiling information for your review</li>
                        <li>Filing-support confirmation when work is completed</li>
                        <li>Receipt and document copies where applicable</li>
                    </ul>

                    <h3>3. Expected timelines</h3>
                    <p><strong>Initial review:</strong> Typically within 1–2 business days after we receive complete information and payment confirmation.</p>
                    <p><strong>Document preparation:</strong> Typically within 3–7 business days after authorization, depending on complexity and completeness of your information.</p>
                    <p><strong>Post-payment confirmation:</strong> Sent by email once your order is received and assigned.</p>
                    <p>Timelines are estimates only. We do not guarantee same-day filing unless explicitly confirmed in writing for your specific order.</p>

                    <h3>4. Customer responsibilities</h3>
                    <p>You must provide accurate applicant information, trademark serial/application numbers, goods/services descriptions, and authorization to proceed. Delays caused by incomplete or inaccurate information may extend delivery times.</p>

                    <h3>5. Support</h3>
                    <p>Questions about delivery status: <a href="<?php echo EMAIL_HREF; ?>"><?php echo EMAIL; ?></a> or <?php echo PHONE; ?>. <?php echo BUSINESS_HOURS; ?>.</p>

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
