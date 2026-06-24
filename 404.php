<?php
require_once __DIR__ . '/include/config.php';
http_response_code(404);
$page_title = 'Page Not Found | ' . WEBSITE_NAME;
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
    <div class="container text-center">
        <h1>404 — Page Not Found</h1>
        <p class="sub_text">The page you requested could not be found.</p>
        <a href="./" class="btn theme-btn mt-3">Return Home</a>
    </div>
</section>
<?php include __DIR__ . '/include/footer.php'; ?>
<?php include __DIR__ . '/include/scripts.php'; ?>
</body>
</html>
