<?php

/**
 * Demo mail configuration for Mailpit (local SMTP).
 *
 * Uses testbootstrap.php values by default. Override via environment variables:
 *   MAIL_HOST, MAIL_PORT, MAIL_FROM
 *
 * If emails don't arrive, try MAIL_HOST=127.0.0.1 (e.g. when localhost
 * resolves to IPv6 but Mailpit listens on IPv4, or when using Docker).
 */
if (file_exists(__DIR__ . '/../test/testbootstrap.php')) {
    require __DIR__ . '/../test/testbootstrap.php';
}

return [
    'host' => getenv('MAIL_HOST') ?: (isset($_REQUEST['mail_host']) ? $_REQUEST['mail_host'] : '127.0.0.1'),
    'port' => (int) (getenv('MAIL_PORT') ?: (isset($_REQUEST['mail_port']) ? $_REQUEST['mail_port'] : 1025)),
    'from' => getenv('MAIL_FROM') ?: (isset($_REQUEST['mail_from']) ? $_REQUEST['mail_from'] : 'demo@localhost'),
];
