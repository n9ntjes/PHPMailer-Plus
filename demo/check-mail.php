<?php

/**
 * Web diagnostic: verify Mailpit connection and config.
 * Open in browser: demo/check-mail.php
 */

require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: text/plain; charset=utf-8');

echo "=== Mail config ===\n";
print_r($config);
echo "\n=== Testing SMTP connection to {$config['host']}:{$config['port']} ===\n\n";

$mail = new PHPMailer(true);

try {
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;
    $mail->Debugoutput = function ($str) {
        echo $str . "\n";
    };
    $mail->isSMTP();
    $mail->Host = $config['host'];
    $mail->Port = $config['port'];
    $mail->SMTPAuth = false;
    $mail->SMTPSecure = '';
    $mail->SMTPAutoTLS = false;

    $mail->setFrom($config['from'], 'Demo Check');
    $mail->addAddress($config['from']);
    $mail->Subject = 'Test from PHPMailer Demo (web)';
    $mail->Body = '<p>If you see this in Mailpit, the web connection works.</p>';
    $mail->AltBody = 'If you see this in Mailpit, the web connection works.';
    $mail->isHTML(true);

    $mail->send();
    echo "\n=== SUCCESS ===\n";
    echo "Email sent. Check Mailpit at http://localhost:8025\n";
} catch (Exception $e) {
    echo "\n=== FAILED ===\n";
    echo $e->getMessage() . "\n";
    echo "\nEnsure Mailpit is running (mailpit) and nothing else is using port 1025.\n";
}
