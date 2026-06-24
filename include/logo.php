<?php
if (!defined('WEBSITE_NAME')) {
    require_once __DIR__ . '/config.php';
}
?>
<a href="./" class="site-logo" aria-label="<?php echo htmlspecialchars(WEBSITE_NAME, ENT_QUOTES, 'UTF-8'); ?>">
    <img
        src="<?php echo htmlspecialchars(LOGO_PATH, ENT_QUOTES, 'UTF-8'); ?>"
        alt="<?php echo htmlspecialchars(WEBSITE_NAME, ENT_QUOTES, 'UTF-8'); ?>"
        class="site-logo-img"
        width="220"
        height="48"
        loading="eager"
    >
</a>
