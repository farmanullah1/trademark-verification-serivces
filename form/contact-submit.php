<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/include/config.php';
require_once dirname(__DIR__) . '/vendor/autoload.php';

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = $_POST;
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';

if (str_contains($contentType, 'application/json')) {
    $raw = file_get_contents('php://input');
    $decoded = json_decode($raw ?: '', true);
    if (is_array($decoded)) {
        $input = array_merge($input, $decoded);
    }
}

$thankyouPath = rtrim(SITE_BASE, '/') . '/thankyou-stepper';

if (!empty($input['website'])) {
    echo json_encode(['success' => true, 'redirect' => $thankyouPath]);
    exit;
}

$name = trim((string)($input['name'] ?? $input['customer_full_name'] ?? $input['firstName'] ?? $input['floatingName'] ?? ''));
$email = trim((string)($input['email'] ?? $input['customer_email'] ?? $input['floatingEmail'] ?? ''));
$phone = trim((string)($input['phone'] ?? $input['customer_phone'] ?? $input['phoneNo'] ?? $input['floatingPhone'] ?? ''));

$formType = trim((string)($input['form_type'] ?? $input['subject'] ?? 'Website inquiry'));

if ($name === '' || $email === '' || $phone === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields with a valid email.']);
    exit;
}

$lines = ["Form: {$formType}", ''];
foreach ($input as $key => $value) {
    if (in_array($key, ['website'], true)) {
        continue;
    }
    if (is_array($value)) {
        $value = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
    $keyLower = strtolower((string)$key);
    if (in_array($keyLower, ['number', 'cvc', 'cc-number', 'cc-cvc'], true) && is_string($value) && strlen($value) > 4) {
        $value = str_repeat('*', max(0, strlen($value) - 4)) . substr($value, -4);
    }
    $lines[] = $key . ': ' . $value;
}

$body = implode("\n", $lines);
$mailSubject = $formType . ' | ' . WEBSITE_NAME;

try {
    $mail = new PHPMailer(true);

    if (SMTP_HOST !== '' && SMTP_PASS !== '') {
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->Port = (int)SMTP_PORT;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        $mail->SMTPSecure = SMTP_SECURE;
    } else {
        $mail->isMail();
    }

    $fromEmail = (SMTP_HOST !== '' && SMTP_PASS !== '' && defined('SMTP_FROM')) ? SMTP_FROM : ADMIN_EMAIL;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($fromEmail, WEBSITE_NAME);
    $mail->addAddress(ADMIN_EMAIL);
    $mail->addAddress(SECONDARY_EMAIL);

    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mail->addReplyTo($email, $name !== '' ? $name : $email);
    }

    $mail->Subject = $mailSubject;
    $mail->Body = $body;

    $mail->send();

    echo json_encode([
        'success' => true,
        'redirect' => $thankyouPath,
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to send message. Please try again or call us.',
    ]);
}
