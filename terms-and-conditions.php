<?php
require_once __DIR__ . '/include/config.php';
$page_title = 'Terms & Conditions | ' . WEBSITE_NAME;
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
        <h1>Terms &amp; Conditions</h1>
        <p class="sub_text">Last updated: <?php echo date('F j, Y'); ?></p>
    </div>
</section>

<section>
    <div class="container">
        <div class="row">
            <div class="col-lg-4"><?php include __DIR__ . '/include/sidebar-nav.php'; ?></div>
            <div class="col-lg-8">
                <div class="shadow-lg about-us legal-content">
                    <p>By using <?php echo SITE_URL; ?> ("Site") operated by <?php echo LEGAL_ENTITY_NAME; ?>, you agree to these Terms &amp; Conditions.</p>

                    <h3>1. Service scope</h3>
                    <p>We provide independent trademark filing-support services limited to:</p>
                    <ul class="service-feature-list">
                        <li>Additional Trademark Classification / Amendment support ($549 per class: $350 USPTO fee + $199 service fee)</li>
                        <li>Trademark Refiling support ($99 service fee + $350 USPTO filing fee per class; one-class total $449)</li>
                    </ul>
                    <p>We are not a law firm and do not provide legal advice or attorney representation unless separately agreed in writing by a licensed attorney.</p>

                    <h3>2. No USPTO affiliation</h3>
                    <p><?php echo SITE_DISCLAIMER; ?></p>

                    <h3>3. No guarantees</h3>
                    <p>We do not guarantee trademark registration, amendment acceptance, examination outcomes, refusal avoidance, or deadline acceptance. Outcomes are determined by the USPTO.</p>

                    <h3>4. Customer responsibilities</h3>
                    <p>You are responsible for providing truthful, complete information and for reviewing all prepared materials before submission. You authorize us to perform preparation and filing-support work only for the service you select.</p>

                    <h3>5. Fees</h3>
                    <p>Service/preparation fees and USPTO government filing fees are disclosed separately. USPTO fees are government fees and are generally non-refundable once paid to the USPTO. See our <a href="refund-policy">Refund Policy</a> for service fee refunds.</p>

                    <h3>6. Delivery</h3>
                    <p>Services are delivered electronically. See our <a href="fulfillment-policy">Fulfillment Policy</a> for delivery timelines and what you receive.</p>

                    <h3>7. Payment authorization</h3>
                    <p>Before payment, you acknowledge: "I understand this is a private service and not the USPTO. I authorize preparation/filing-support work for the selected service."</p>

                    <h3>8. Limitation of liability</h3>
                    <p>To the fullest extent permitted by law, our liability is limited to the service fees paid for the specific order giving rise to the claim. We are not liable for USPTO decisions, delays, or actions by third parties.</p>

                    <h3>9. Chargebacks</h3>
                    <p>Contact us before initiating a chargeback. We may provide documentation of services performed.</p>

                    <h3>10. Governing law</h3>
                    <p>These Terms are governed by the laws of the Commonwealth of Virginia, USA, without regard to conflict-of-law principles.</p>

                    <h3>11. Contact</h3>
                    <p><?php echo LEGAL_ENTITY_NAME; ?>, <?php echo ADDRESS; ?>. <a href="<?php echo EMAIL_HREF; ?>"><?php echo EMAIL; ?></a> | <?php echo PHONE; ?>.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/include/footer.php'; ?>
<?php include __DIR__ . '/include/scripts.php'; ?>
</body>
</html>
