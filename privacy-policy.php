<?php
require_once __DIR__ . '/include/config.php';
$page_title = 'Privacy Policy | ' . WEBSITE_NAME;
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
        <h1>Privacy Policy</h1>
        <p class="sub_text">Last updated: <?php echo date('F j, Y'); ?></p>
    </div>
</section>

<section>
    <div class="container">
        <div class="row">
            <div class="col-lg-4"><?php include __DIR__ . '/include/sidebar-nav.php'; ?></div>
            <div class="col-lg-8">
                <div class="shadow-lg about-us legal-content">
                    <p><?php echo LEGAL_ENTITY_NAME; ?> ("we," "us," or "our") operates <?php echo SITE_URL; ?>. This Privacy Policy explains how we collect, use, and protect your information.</p>

                    <h3>1. Information we collect</h3>
                    <ul class="service-feature-list">
                        <li>Name, email address, and phone number</li>
                        <li>Trademark serial or application numbers</li>
                        <li>Business and applicant details you provide</li>
                        <li>Payment information processed by Stripe or other payment processors (we do not store full card numbers)</li>
                        <li>Uploaded documents and support communications</li>
                        <li>Technical data such as IP address and browser type</li>
                    </ul>

                    <h3>2. How we use your information</h3>
                    <p>We use collected information to deliver services, process payments, provide customer support, comply with legal obligations, prevent fraud, and maintain business records related to trademark classification and refiling support.</p>

                    <h3>3. Information sharing</h3>
                    <p>We may share information with:</p>
                    <ul class="service-feature-list">
                        <li>Payment processors (e.g., Stripe) to complete transactions</li>
                        <li>Service providers who assist with operations, email, or document handling</li>
                        <li>Filing professionals or portals when you authorize submission</li>
                        <li>Government systems when you authorize a filing</li>
                        <li>Authorities when required by law</li>
                    </ul>
                    <p>We do not sell your personal information.</p>

                    <h3>4. Data retention</h3>
                    <p>We retain information as needed to provide services, meet legal obligations, resolve disputes, and enforce agreements.</p>

                    <h3>5. Security</h3>
                    <p>We use reasonable administrative, technical, and organizational measures to protect your information. No method of transmission over the Internet is 100% secure.</p>

                    <h3>6. Your rights and requests</h3>
                    <p>To access, correct, or request deletion of your personal information, contact <a href="<?php echo EMAIL_HREF; ?>"><?php echo EMAIL; ?></a>. We will respond within a reasonable time.</p>

                    <h3>7. Contact</h3>
                    <p><?php echo LEGAL_ENTITY_NAME; ?>, <?php echo ADDRESS; ?>. Email: <a href="<?php echo EMAIL_HREF; ?>"><?php echo EMAIL; ?></a>. Phone: <?php echo PHONE; ?>.</p>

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
