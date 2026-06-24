<?php
if (!defined('SITE_DISCLAIMER')) {
    require_once __DIR__ . '/config.php';
}
$disclaimer_class = $disclaimer_class ?? 'site-disclaimer';
?>
<div class="<?php echo htmlspecialchars($disclaimer_class, ENT_QUOTES, 'UTF-8'); ?>" role="note">
    <p><i class="fa-solid fa-circle-info me-2" aria-hidden="true"></i><?php echo SITE_DISCLAIMER; ?></p>
</div>
