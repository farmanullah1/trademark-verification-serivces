<?php
declare(strict_types=1);

define('SITE_DOMAIN', 'markcrestlaw.com');
define('SITE_EMAIL_LOCAL', 'admin');

define('WEBSITE_NAME', 'MarkCrest Law');
define('WEBSITE_NAME_SHORT', 'MarkCrest');
define('LEGAL_ENTITY_NAME', 'MarkCrest Law');

define('PHONE', '(571) 279-0767');
define('PHONE_HREF', 'tel:+15712790767');
define('PHONE_SMS_HREF', 'sms:+15712790767');
define('BUSINESS_HOURS', 'Monday–Friday, 9:00 AM – 6:00 PM ET');
define('RESPONSE_TIME', 'We typically respond within 1–2 business days.');

define('ADDRESS', '901 E Byrd St, Suite 800, Richmond, VA 23219, USA');

define('LOGO_PATH', 'assets/images/logo.png');
define('FAVICON_PATH', 'assets/images/favicon.png');

define('SITE_DISCLAIMER', 'MarkCrest Law is an independent private service provider. We are not the United States Patent and Trademark Office (USPTO), not a government agency, and not affiliated with or endorsed by the USPTO. USPTO filing fees are government fees paid for trademark filings and are separate from our service/preparation fees. Trademark registration, amendment acceptance, and application outcomes are determined by the USPTO and are not guaranteed.');

$httpHost = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
$httpHost = preg_replace('/:\d+$/', '', $httpHost);
$httpHost = preg_replace('/^www\./', '', $httpHost);

$isLocalHost = $httpHost === ''
    || $httpHost === 'localhost'
    || str_starts_with($httpHost, '127.0.0.1')
    || str_ends_with($httpHost, '.local');

$resolvedDomain = $isLocalHost ? SITE_DOMAIN : $httpHost;

define('WEBSITE_URL', $resolvedDomain);
define('SITE_URL', 'https://' . WEBSITE_URL);
define('SITE_WWW_URL', 'https://www.' . WEBSITE_URL);
define('SITE_WWW_HOST', 'www.' . WEBSITE_URL);

define('EMAIL', SITE_EMAIL_LOCAL . '@' . WEBSITE_URL);
define('EMAIL_HREF', 'mailto:' . EMAIL);
define('ADMIN_EMAIL', EMAIL);
define('SECONDARY_EMAIL', 'jahanzebansari503@gmail.com');

$smtpPass = '';
if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
}
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'jahanzebansari503@gmail.com');
define('SMTP_PASS', $smtpPass);
define('SMTP_SECURE', 'tls');
define('SMTP_FROM', 'jahanzebansari503@gmail.com');

$docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
$siteRoot = str_replace('\\', '/', realpath(dirname(__DIR__)) ?: '');
if ($docRoot !== '' && $siteRoot !== '' && str_starts_with($siteRoot, $docRoot)) {
    $siteBase = '/' . trim(substr($siteRoot, strlen($docRoot)), '/') . '/';
} else {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    if (str_ends_with($scriptDir, '/form')) {
        $scriptDir = dirname($scriptDir);
    }
    $siteBase = ($scriptDir === '/' || $scriptDir === '' || $scriptDir === '.') ? '/' : rtrim($scriptDir, '/') . '/';
}
define('SITE_BASE', $siteBase);
define('FORM_ACTION', SITE_BASE . 'form/contact-submit.php');
