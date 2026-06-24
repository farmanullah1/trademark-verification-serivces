<?php
if (!defined('WEBSITE_NAME')) {
    require_once __DIR__ . '/config.php';
}
?>
    <div class="header-top">
        <div class="container">
            <div class="navtop">
                <a href="<?php echo PHONE_HREF; ?>"><i class="fa-solid fa-phone"></i> Call Us: <?php echo PHONE; ?></a>
                <a href="<?php echo EMAIL_HREF; ?>"><i class="fa-solid fa-envelope"></i> <?php echo EMAIL; ?></a>
                <span class="header-hours"><i class="fa-solid fa-clock"></i> <?php echo BUSINESS_HOURS; ?></span>
            </div>
        </div>
    </div>

    <nav class="navbar sticky-top navbar-expand-xl navbar-light site-nav">
        <div class="container">
            <div class="navbar-brand p-0"><?php include __DIR__ . '/logo.php'; ?></div>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarOffcanvas"
                aria-controls="navbarOffcanvas" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="offcanvas offcanvas-end" id="navbarOffcanvas" tabindex="-1"
                aria-labelledby="offcanvasNavbarLabel">
                <div class="offcanvas-header">
                    <?php include __DIR__ . '/logo.php'; ?>
                    <button type="button" class="btn-close btn-close-dark text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <div class="navbar-nav justify-content-end flex-grow-1 pe-3">
                        <a class="nav-item nav-link<?php echo ($current_page ?? '') === 'home' ? ' active' : ''; ?>"<?php echo ($current_page ?? '') === 'home' ? ' aria-current="page"' : ''; ?> href="./">Home</a>
                        <div class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button">
                                Services
                                <i class="fa fa-chevron-down ms-1" id="dropdownIcon"></i>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="additional-trademark-classification">Additional Classification / Amendment</a></li>
                                <li><a class="dropdown-item" href="trademark-refiling">Trademark Refiling</a></li>
                                <li><a class="dropdown-item" href="./">Free Trademark Search</a></li>
                            </ul>
                        </div>
                        <a class="nav-item nav-link<?php echo ($current_page ?? '') === 'about-us' ? ' active' : ''; ?>" href="about-us">About Us</a>
                        <a class="nav-item nav-link<?php echo ($current_page ?? '') === 'contact-us' ? ' active' : ''; ?>" href="contact-us">Contact Us</a>
                        <a href="contact-us" class="nav-item nav-link btn theme-btn">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
