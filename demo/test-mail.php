<?php

/**
 * CLI test script to verify Mailpit SMTP connection.
 * Run: php demo/test-mail.php
 */

require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/config.php';

echo "Mail config: " . json_encode($config, JSON_PRETTY_PRINT) . "\n";
echo "Testing connection to {$config['host']}:{$config['port']}...\n\n";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;
    $mail->isSMTP();
    $mail->Host = $config['host'];
    $mail->Port = $config['port'];
    $mail->SMTPAuth = false;
    $mail->SMTPSecure = '';
    $mail->SMTPAutoTLS = false;

    $mail->setFrom($config['from'], 'Demo Test');
    $mail->addAddress($config['from']);
    $mail->Subject = 'Test from PHPMailer Demo';
    $mail->Body = '<p>If you see this in Mailpit, the connection works.</p>';
    $mail->AltBody = 'If you see this in Mailpit, the connection works.';
    $mail->isHTML(true);

    $mail->send();
    echo "\nSUCCESS: Email sent. Check Mailpit web UI (usually http://localhost:8025)\n";
} catch (Exception $e) {
    echo "\nFAILED: " . $e->getMessage() . "\n";
    echo "Ensure Mailpit is running: mailpit (or docker run -p 1025:1025 -p 8025:8025 axllent/mailpit)\n";
    exit(1);
}
