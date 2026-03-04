<?php

$result = null;
if (isset($_GET['success'])) {
    $result = ['success' => true, 'message' => $_GET['success']];
} elseif (isset($_GET['error'])) {
    $result = ['success' => false, 'message' => $_GET['error']];
}

$recipients = [
    'kakeke2256@keecs.com' => 'Recipient One',
    'recipient2@example.com' => 'Recipient Two',
    'recipient3@example.com' => 'Recipient Three',
    'to@example.com' => 'Test Recipient',
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHPMailer Demo - Send Email</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; max-width: 32rem; margin: 2rem auto; padding: 0 1rem; }
        h1 { font-size: 1.25rem; margin-bottom: 1.5rem; }
        label { display: block; margin-bottom: 0.25rem; font-weight: 500; }
        input, select, textarea { width: 100%; padding: 0.5rem; margin-bottom: 1rem; border: 1px solid #ccc; border-radius: 4px; }
        textarea { min-height: 6rem; resize: vertical; }
        button { padding: 0.5rem 1.25rem; background: #2563eb; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        button:hover { background: #1d4ed8; }
        .message { padding: 0.75rem; margin: 1rem 0; border-radius: 4px; }
        .message.success { background: #dcfce7; color: #166534; }
        .message.error { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <h1>PHPMailer Demo – Send Email</h1>
    <p><a href="editor.php">Open email editor</a></p>

    <?php if ($result): ?>
        <div class="message <?= $result['success'] ? 'success' : 'error' ?>">
            <?= htmlspecialchars($result['message']) ?>
        </div>
    <?php endif; ?>

    <form method="post" action="send.php">
        <label for="recipient">Recipient</label>
        <select id="recipient" name="recipient" required>
            <option value="">— Choose recipient —</option>
            <?php foreach ($recipients as $email => $name): ?>
                <option value="<?= htmlspecialchars($email) ?>">
                    <?= htmlspecialchars($name) ?> &lt;<?= htmlspecialchars($email) ?>&gt;
                </option>
            <?php endforeach; ?>
        </select>

        <label for="subject">Subject</label>
        <input type="text" id="subject" name="subject" value="Test Email" required>

        <label for="body">Message (HTML)</label>
        <textarea id="body" name="body" required><h1>Hello World</h1></textarea>

        <label for="alt_body">Plain-text alternative</label>
        <textarea id="alt_body" name="alt_body">This is a test email</textarea>

        <button type="submit">Send Email</button>
    </form>
</body>
</html>
