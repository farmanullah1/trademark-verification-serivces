<?php
if (!defined('WEBSITE_NAME')) {
    require_once __DIR__ . '/config.php';
}
$form_subject = $form_subject ?? ('Website inquiry | ' . WEBSITE_NAME);
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$page_url = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '');
?>
<input type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;height:0;width:0;opacity:0">
<input type="hidden" name="url" value="<?php echo htmlspecialchars($page_url, ENT_QUOTES, 'UTF-8'); ?>">
<input type="hidden" name="domain" value="<?php echo htmlspecialchars($_SERVER['SERVER_NAME'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
<input type="hidden" name="subject" value="<?php echo htmlspecialchars($form_subject, ENT_QUOTES, 'UTF-8'); ?>">
<input type="hidden" name="source" value="<?php echo htmlspecialchars($_SERVER['HTTP_REFERER'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
<input type="hidden" name="keyword" value="<?php echo htmlspecialchars($_GET['keyword'] ?? '---', ENT_QUOTES, 'UTF-8'); ?>">
<input type="hidden" name="matchtype" value="<?php echo htmlspecialchars($_GET['matchtype'] ?? '---', ENT_QUOTES, 'UTF-8'); ?>">
<input type="hidden" name="msclkid" value="<?php echo htmlspecialchars($_GET['msclkid'] ?? '---', ENT_QUOTES, 'UTF-8'); ?>">
<input type="hidden" name="gclid" value="<?php echo htmlspecialchars($_GET['gclid'] ?? '---', ENT_QUOTES, 'UTF-8'); ?>">
