<?php
if (!defined('WEBSITE_NAME')) {
    require_once __DIR__ . '/config.php';
}
$sidebar_title = $sidebar_title ?? 'Our Services';
?>
<div class="trademark_services shadow-lg rounded">
    <div class="heading"><?php echo htmlspecialchars($sidebar_title, ENT_QUOTES, 'UTF-8'); ?></div>
    <a href="additional-trademark-classification" class="links">Additional Classification / Amendment</a>
    <a href="trademark-refiling" class="links">Trademark Refiling</a>
    <a href="./" class="links">Free Trademark Search</a>
    <a href="about-us" class="links">About Us</a>
    <a href="contact-us" class="links">Contact Us</a>
</div>
