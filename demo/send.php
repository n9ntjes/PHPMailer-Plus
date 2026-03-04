<?php

/**
 * Send Email API Endpoint
 *
 * Accepts POST requests with JSON body or form data:
 *   - recipient (required): Email address
 *   - subject (optional): Email subject
 *   - body (optional): HTML body
 *   - alt_body (optional): Plain text body
 *
 * Add ?debug=1 to enable SMTP debug output (for troubleshooting).
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (isAjaxRequest()) {
        header('Content-Type: application/json');
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    } else {
        header('Location: index.php?error=' . urlencode('Method not allowed'));
    }
    exit;
}

require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function isAjaxRequest()
{
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function respond($message, $success, $code = 200)
{
    if (isAjaxRequest()) {
        header('Content-Type: application/json');
        if ($code >= 400) {
            http_response_code($code);
        }
        echo json_encode(['success' => $success, 'message' => $message]);
    } else {
        $param = $success ? 'success' : 'error';
        header('Location: index.php?' . $param . '=' . urlencode($message));
    }
    exit;
}

$config = require __DIR__ . '/config.php';

$input = $_POST;
$contentType = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';
if (empty($input) && strpos($contentType, 'application/json') === 0) {
    $input = (array) json_decode(file_get_contents('php://input') ?: '{}', true);
}

$recipient = trim(isset($input['recipient']) ? $input['recipient'] : '');
$subject = trim(isset($input['subject']) ? $input['subject'] : 'Test Email');
$body = trim(isset($input['body']) ? $input['body'] : '<h1>Hello World</h1>');
$altBody = trim(isset($input['alt_body']) ? $input['alt_body'] : 'This is a test email');

if (empty($recipient)) {
    respond('Recipient is required', false, 400);
}

if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
    respond('Invalid email address', false, 400);
}

$debug = !empty($_GET['debug']) || !empty($input['debug']);

$mail = new PHPMailer(true);

try {
    $mail->SMTPDebug = $debug ? SMTP::DEBUG_SERVER : SMTP::DEBUG_OFF;
    if ($debug) {
        $mail->Debugoutput = 'error_log';
    }

    $mail->isSMTP();
    $mail->Host = $config['host'];
    $mail->Port = $config['port'];
    $mail->SMTPAuth = false;
    $mail->SMTPSecure = '';
    $mail->SMTPAutoTLS = false;

    $mail->setFrom($config['from'], 'Demo Sender');
    $mail->addAddress($recipient);

    $mail->Subject = $subject;
    $mail->Body = $body;
    $mail->AltBody = $altBody;
    $mail->isHTML(true);
    $mail->CharSet = PHPMailer::CHARSET_UTF8;

    $result = $mail->send();

    if ($result) {
        respond('Message has been sent.', true);
    }

    respond('Mailer Error: ' . $mail->ErrorInfo, false, 500);
} catch (Exception $e) {
    respond('Send failed: ' . $e->getMessage(), false, 500);
}
