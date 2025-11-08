<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title><?= htmlspecialchars($appName) ?></title>
    <style>
      body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin: 2rem; }
      .card { max-width: 720px; padding: 1.25rem 1.5rem; border: 1px solid #eee; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.05); }
      code { background: #f7f7f7; padding: 0.2rem 0.35rem; border-radius: 6px; }
      a { text-decoration: none; }
    </style>
  </head>
  <body>
    <div class="card">
      <h1>👋 Hello from Cloudways</h1>
      <p>This is a minimal PHP app. Try editing <code>app/Views/home.php</code> and redeploying.</p>
      <ul>
        <li>Route: <code>/</code> → home</li>
        <li>Route: <code>/db-test</code> → verify DB connection (configure in <code>config.php</code>)</li>
      </ul>
      <p>App name: <strong><?= htmlspecialchars($appName) ?></strong></p>
      <p><a href="/db-test">Test DB connection</a> (after setting <code>DB_*</code> in <code>config.php</code>)</p>
    </div>
  </body>
</html>
