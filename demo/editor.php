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

$defaultHtml = '<h1>Hello World</h1>
<p>This is a sample email. Edit the HTML and CSS to customize.</p>
<table>
  <tr><th>Name</th><th>Value</th></tr>
  <tr><td>Item</td><td>123</td></tr>
</table>';

$defaultCss = 'body {
  font-family: Georgia, serif;
  color: #333;
  max-width: 600px;
  margin: 0 auto;
  padding: 20px;
}
h1 {
  color: #1a365d;
  border-bottom: 2px solid #3182ce;
}
table {
  border-collapse: collapse;
  width: 100%;
}
td, th {
  border: 1px solid #e2e8f0;
  padding: 8px;
}
th {
  background: #edf2f7;
}';

$templates = [
    'default' => [
        'name' => 'Default',
        'html' => $defaultHtml,
        'css' => $defaultCss,
    ],
    'minimal' => [
        'name' => 'Minimal',
        'html' => '<h1>Simple heading</h1>
<p>Clean, minimal layout. No borders, no frills.</p>
<p>Perfect for short announcements.</p>',
        'css' => 'body {
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  color: #1a1a1a;
  max-width: 560px;
  margin: 0 auto;
  padding: 32px 24px;
}
h1 {
  font-size: 24px;
  font-weight: 600;
  margin: 0 0 16px;
}
p {
  margin: 0 0 12px;
  line-height: 1.6;
  font-size: 15px;
}',
    ],
    'newsletter' => [
        'name' => 'Newsletter',
        'html' => '<div class="header">Newsletter</div>
<h1>Welcome to Our Newsletter</h1>
<p>Thanks for subscribing. Here\'s what\'s new this week.</p>
<div class="article">
  <h2>Article Title</h2>
  <p>Article excerpt or summary goes here. Click below to read more.</p>
  <a href="#" class="cta">Read more</a>
</div>
<div class="footer">You received this because you subscribed. Unsubscribe</div>',
        'css' => 'body {
  font-family: Georgia, serif;
  color: #333;
  max-width: 600px;
  margin: 0 auto;
  padding: 0;
  background: #f8f8f8;
}
.header {
  background: #2563eb;
  color: white;
  padding: 16px 24px;
  font-weight: 600;
  font-size: 18px;
}
h1 {
  margin: 0;
  padding: 24px 24px 8px;
  font-size: 28px;
  color: #1e3a5f;
}
p {
  padding: 0 24px;
  line-height: 1.6;
  margin: 0 0 16px;
}
.article {
  background: white;
  margin: 16px 24px;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.08);
}
.article h2 {
  margin: 0 0 8px;
  font-size: 20px;
}
.cta {
  display: inline-block;
  background: #2563eb;
  color: white;
  padding: 10px 20px;
  text-decoration: none;
  border-radius: 6px;
  margin-top: 8px;
}
.footer {
  padding: 24px;
  font-size: 12px;
  color: #666;
  border-top: 1px solid #e5e7eb;
}',
    ],
    'dark' => [
        'name' => 'Dark / Modern',
        'html' => '<div class="card">
  <h1>Modern Dark</h1>
  <p>Bold, dark aesthetic for standout emails.</p>
  <ul>
    <li>Feature one</li>
    <li>Feature two</li>
    <li>Feature three</li>
  </ul>
  <p class="small">A sophisticated look.</p>
</div>',
        'css' => 'body {
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  background: #0f172a;
  color: #e2e8f0;
  margin: 0;
  padding: 24px;
  min-height: 100%;
}
.card {
  max-width: 480px;
  margin: 0 auto;
  background: #1e293b;
  border-radius: 12px;
  padding: 32px;
  border: 1px solid #334155;
}
h1 {
  margin: 0 0 16px;
  font-size: 24px;
  color: #f8fafc;
}
p {
  margin: 0 0 12px;
  line-height: 1.6;
  color: #94a3b8;
}
ul {
  margin: 16px 0;
  padding-left: 20px;
  color: #94a3b8;
}
.small {
  font-size: 13px;
  color: #64748b;
}',
    ],
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Editor — PHPMailer Demo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #1e1e1e;
            --bg-panel: #252526;
            --bg-input: #3c3c3c;
            --border: #404040;
            --text: #d4d4d4;
            --text-dim: #9d9d9d;
            --accent: #0e639c;
            --accent-hover: #1177bb;
            --success: #4ec9b0;
            --error: #f48771;
        }
        *, *::before, *::after { box-sizing: border-box; }
        html, body { height: 100%; margin: 0; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--bg-dark);
            color: var(--text);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .toolbar {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 10px 16px;
            background: var(--bg-panel);
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }
        .toolbar label { font-size: 12px; color: var(--text-dim); margin-right: 4px; }
        .toolbar select, .toolbar input {
            background: var(--bg-input);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 6px 10px;
            border-radius: 4px;
            font-family: inherit;
            font-size: 13px;
        }
        .toolbar select { min-width: 200px; }
        .toolbar input { flex: 1; min-width: 150px; }
        .toolbar .spacer { flex: 1; }
        .btn {
            padding: 8px 18px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: 500;
            font-size: 13px;
            cursor: pointer;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn:hover { background: var(--accent-hover); }
        .btn:disabled { opacity: 0.5; cursor: not-allowed; }
        .panels {
            flex: 1;
            display: flex;
            min-height: 0;
        }
        .panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--border);
            min-width: 0;
        }
        .panel:last-child { border-right: none; }
        .panel-header {
            padding: 8px 12px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-dim);
            background: var(--bg-panel);
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .panel-hint {
            font-weight: 400;
            font-size: 10px;
            opacity: 0.8;
        }
        .panel-content {
            flex: 1;
            display: flex;
            min-height: 0;
            position: relative;
        }
        .editor-wrap {
            flex: 1;
            display: flex;
            overflow: hidden;
            min-height: 0;
        }
        .monaco-container {
            flex: 1;
            min-width: 0;
            min-height: 0;
        }
        .preview-wrap {
            flex: 1;
            overflow: auto;
            background: #fff;
        }
        .preview-frame {
            width: 100%;
            height: 100%;
            border: none;
            background: #fff;
        }
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 12px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            z-index: 1000;
            animation: slideIn 0.2s ease;
        }
        .toast.success { background: #0d4a2c; color: var(--success); }
        .toast.error { background: #5c1f1f; color: var(--error); }
        @keyframes slideIn {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <label for="template">Template</label>
        <select id="template">
            <?php foreach ($templates as $id => $t): ?>
                <option value="<?= htmlspecialchars($id) ?>"><?= htmlspecialchars($t['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <label for="recipient">To</label>
        <select id="recipient">
            <option value="">— Select recipient —</option>
            <?php foreach ($recipients as $email => $name): ?>
                <option value="<?= htmlspecialchars($email) ?>"><?= htmlspecialchars($name) ?> &lt;<?= htmlspecialchars($email) ?>&gt;</option>
            <?php endforeach; ?>
        </select>
        <label for="subject">Subject</label>
        <input type="text" id="subject" placeholder="Email subject" value="Test Email">
        <div class="spacer"></div>
        <button type="button" class="btn" id="sendBtn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/>
            </svg>
            Send
        </button>
    </div>

    <div class="panels">
        <div class="panel">
            <div class="panel-header"><span>HTML</span><span class="panel-hint">Ctrl+Space for suggestions</span></div>
            <div class="panel-content">
                <div class="editor-wrap">
                    <div class="monaco-container" id="htmlEditorContainer"></div>
                </div>
            </div>
        </div>
        <div class="panel">
            <div class="panel-header">Preview</div>
            <div class="panel-content">
                <div class="preview-wrap">
                    <iframe class="preview-frame" id="preview" title="Email preview"></iframe>
                </div>
            </div>
        </div>
        <div class="panel">
            <div class="panel-header"><span>CSS</span><span class="panel-hint">Ctrl+Space for suggestions</span></div>
            <div class="panel-content">
                <div class="editor-wrap">
                    <div class="monaco-container" id="cssEditorContainer"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/monaco-editor@0.45.0/min/vs/loader.js"></script>
    <script>
var TEMPLATES = <?= json_encode($templates) ?>;

require.config({
    paths: { vs: 'https://cdn.jsdelivr.net/npm/monaco-editor@0.45.0/min/vs' },
    'vs/nls': { availableLanguages: { '*': 'en' } }
});

require(['vs/editor/editor.main'], function() {
    var preview = document.getElementById('preview');
    var recipient = document.getElementById('recipient');
    var subject = document.getElementById('subject');
    var sendBtn = document.getElementById('sendBtn');
    var templateSelect = document.getElementById('template');

    var monacoOptions = {
        theme: 'vs-dark',
        automaticLayout: true,
        minimap: { enabled: false },
        fontSize: 13,
        scrollBeyondLastLine: false,
        lineNumbers: 'on',
        roundedSelection: true,
        wordWrap: 'on',
        formatOnPaste: true,
        formatOnType: true,
        suggestOnTriggerCharacters: true,
        quickSuggestions: true,
        tabSize: 4,
        renderLineHighlight: 'line',
        folding: true,
        bracketPairColorization: { enabled: true }
    };

    var htmlEditor = monaco.editor.create(document.getElementById('htmlEditorContainer'), Object.assign({
        value: <?= json_encode($defaultHtml) ?>,
        language: 'html'
    }, monacoOptions));

    var cssEditor = monaco.editor.create(document.getElementById('cssEditorContainer'), Object.assign({
        value: <?= json_encode($defaultCss) ?>,
        language: 'css'
    }, monacoOptions));

    function buildPreviewDoc() {
        return '<!DOCTYPE html><html><head><meta charset="utf-8"><style>' +
            cssEditor.getValue() + '</style></head><body>' +
            htmlEditor.getValue() + '</body></html>';
    }

    function updatePreview() {
        try {
            preview.srcdoc = buildPreviewDoc();
        } catch (e) {
            preview.srcdoc = '<p style="color:#c00">Preview error</p>';
        }
    }

    var previewTimer;
    function schedulePreview() {
        clearTimeout(previewTimer);
        previewTimer = setTimeout(updatePreview, 150);
    }

    htmlEditor.onDidChangeModelContent(schedulePreview);
    cssEditor.onDidChangeModelContent(schedulePreview);
    updatePreview();

    templateSelect.addEventListener('change', function() {
        var t = TEMPLATES[this.value];
        if (t) {
            htmlEditor.setValue(t.html);
            cssEditor.setValue(t.css);
            updatePreview();
        }
    });

    function showToast(message, isSuccess) {
        var el = document.createElement('div');
        el.className = 'toast ' + (isSuccess ? 'success' : 'error');
        el.textContent = message;
        document.body.appendChild(el);
        setTimeout(function() { el.remove(); }, 4000);
    }

    sendBtn.addEventListener('click', async function() {
        var to = recipient.value.trim();
        if (!to) {
            showToast('Please select a recipient', false);
            return;
        }
        var subj = subject.value.trim() || 'Test Email';
        var doc = buildPreviewDoc();

        sendBtn.disabled = true;
        try {
            var form = new FormData();
            form.append('recipient', to);
            form.append('subject', subj);
            form.append('body', doc);
            form.append('alt_body', htmlEditor.getValue().replace(/<[^>]+>/g, '').trim() || 'No plain text version.');

            var res = await fetch('send.php', {
                method: 'POST',
                body: form,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            var data = await res.json().catch(function() { return {}; });
            if (data.success) {
                showToast(data.message || 'Email sent', true);
            } else {
                showToast(data.message || 'Send failed', false);
            }
        } catch (err) {
            showToast('Failed to send: ' + (err.message || 'Network error'), false);
        } finally {
            sendBtn.disabled = false;
        }
    });
});
    </script>
</body>
</html>
