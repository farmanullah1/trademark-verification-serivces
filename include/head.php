<?php
if (!defined('WEBSITE_NAME')) {
    require_once __DIR__ . '/config.php';
}

$page_title = $page_title ?? (WEBSITE_NAME . ' | USPTO Trademark Services');
?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?php echo htmlspecialchars(FAVICON_PATH, ENT_QUOTES, 'UTF-8'); ?>" type="image/png">
    <link rel="apple-touch-icon" href="<?php echo htmlspecialchars(FAVICON_PATH, ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" />
    <link rel="stylesheet" href="assets/css/animate.css">
    <link rel="stylesheet" href="assets/css/style.css?v=1.1">
    <link rel="stylesheet" href="assets/css/brand.css?v=1.1">
    <link rel="stylesheet" href="assets/css/modern-ui.css?v=1.5">
    <link rel="stylesheet" href="assets/css/responsive.css?v=1.1">
    <script>
        window.TVS_SITE_BASE = <?php echo json_encode(SITE_BASE, JSON_UNESCAPED_SLASHES); ?>;
        window.TVS_FORM_URL = <?php echo json_encode(FORM_ACTION, JSON_UNESCAPED_SLASHES); ?>;
    </script>
<?php if (!empty($head_extra)) { echo $head_extra; } ?>
