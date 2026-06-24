<?php
if (!defined('WEBSITE_NAME')) {
    require_once __DIR__ . '/config.php';
}
?>
    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="logo_section">
                        <a href="./" class="site-logo" aria-label="<?php echo htmlspecialchars(WEBSITE_NAME, ENT_QUOTES, 'UTF-8'); ?>">
                            <img
                                src="assets/images/FooterLogo.png"
                                alt="<?php echo htmlspecialchars(WEBSITE_NAME, ENT_QUOTES, 'UTF-8'); ?>"
                                class="site-logo-img"
                                width="220"
                                height="48"
                                loading="lazy"
                            >
                        </a>
                        <p class="sub-text">
                            Independent trademark classification and refiling support for U.S. applicants.
                        </p>
                        <p class="footer-entity"><strong><?php echo LEGAL_ENTITY_NAME; ?></strong><br><?php echo ADDRESS; ?></p>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <p class="footer-heading">Services</p>
                    <div class="footer_links">
                        <a href="additional-trademark-classification">Additional Classification</a>
                        <a href="trademark-refiling">Trademark Refiling</a>
                        <a href="./">Free Trademark Search</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <p class="footer-heading">Policies</p>
                    <div class="footer_links">
                        <a href="privacy-policy">Privacy Policy</a>
                        <a href="terms-and-conditions">Terms &amp; Conditions</a>
                        <a href="refund-policy">Refund Policy</a>
                        <a href="fulfillment-policy">Fulfillment Policy</a>
                        <a href="about-us">About Us</a>
                        <a href="contact-us">Contact Us</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <p class="footer-heading">Contact</p>
                    <div class="footer-contact">
                        <a href="<?php echo PHONE_HREF; ?>"><i class="fa-solid fa-phone"></i> <?php echo PHONE; ?></a>
                        <a href="<?php echo EMAIL_HREF; ?>"><i class="fa-solid fa-envelope"></i> <?php echo EMAIL; ?></a>
                        <span><i class="fa-solid fa-clock"></i> <?php echo BUSINESS_HOURS; ?></span>
                    </div>
                </div>
            </div>
            <div class="footer-disclaimer-wrap">
                <?php $disclaimer_class = 'site-disclaimer site-disclaimer--footer'; include __DIR__ . '/disclaimer.php'; ?>
            </div>
            <div class="footer-bottom">
                &copy; <?php echo date('Y'); ?> <?php echo LEGAL_ENTITY_NAME; ?>. All rights reserved.
            </div>
        </div>
    </footer>
