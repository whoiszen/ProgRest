<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Access Denied</title>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #0D0D1A; color: #fff; font-family: 'Rajdhani', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; text-align: center; padding: 24px; }
        .code { font-size: 96px; font-weight: 700; color: #7C3AED; line-height: 1; opacity: 0.6; }
        .title { font-size: 28px; font-weight: 700; text-transform: uppercase; letter-spacing: 4px; margin: 12px 0 8px; color: #EF4444; }
        .msg { color: #A1A1AA; font-size: 14px; margin-bottom: 32px; }
        .btn { background: #7C3AED; color: #fff; border: none; border-radius: 10px; padding: 12px 32px; font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; cursor: pointer; text-decoration: none; box-shadow: 0 0 16px rgba(124,58,237,0.5); }
        .btn:hover { background: #6d28d9; }
    </style>
</head>
<body>
    <div>
        <div class="code">403</div>
        <div class="title">⛔ Access Denied</div>
        <p class="msg">You do not have permission to access this area.<br>Your rank is insufficient for this zone.</p>
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : '/' }}" class="btn">← Retreat</a>
    </div>
</body>
</html>
