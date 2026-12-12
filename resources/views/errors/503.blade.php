<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Scheduled Maintenance</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; background: #0f172a; color: #f8fafc; display: flex; min-height: 100vh; align-items: center; justify-content: center; padding: 24px; }
        .card { max-width: 520px; background: #1e293b; border: 1px solid #334155; border-radius: 16px; padding: 36px; text-align: center; }
        h1 { margin: 12px 0; font-size: 28px; }
        p { color: #cbd5e1; line-height: 1.6; }
    </style>
</head>
<body>
    <div class="card">
        <div style="color:#38bdf8;font-weight:700;letter-spacing:0.1em;font-size:13px;">MAINTENANCE MODE</div>
        <h1>We'll be right back</h1>
        <p>{{ $message ?? 'Scheduled maintenance is in progress.' }}</p>
    </div>
</body>
</html>
