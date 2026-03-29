<?php
/**
 * Safe default "home" page when no parameter is given.
 */
?>
<!DOCTYPE html>
<html>
<head>
    <title>RFI Demo - Home</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 2em auto; padding: 0 1em; }
        code { background: #f4f4f4; padding: 2px 6px; border-radius: 4px; }
        .warn { background: #fff3cd; border: 1px solid #ffc107; padding: 1em; border-radius: 4px; margin: 1em 0; }
    </style>
</head>
<body>
    <h1>RFI Demo – Home</h1>
    <p>This is the default page. Try including a file via the <code>page</code> parameter.</p>
    <div class="warn">
        <strong>Warning:</strong> This app is intentionally vulnerable for educational purposes only.
    </div>
    <p>Example (local file): <code>?page=home.php</code></p>
</body>
</html>
