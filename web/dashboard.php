<?php
$logFile = dirname(__DIR__) . '/logs/app.log';
$logContent = file_exists($logFile) ? file_get_contents($logFile) : 'Лог-файл не знайдено';
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Telegram Watcher Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 900px;
            margin-top: 50px;
        }
        pre {
            background: #212529;
            color: #00ff88;
            border-radius: 10px;
            padding: 20px;
            font-size: 0.9rem;
            font-family: monospace;
            max-height: 600px;
            overflow-y: auto;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Telegram Watcher — Статус</h4>
            <small><?= date('Y-m-d H:i:s') ?></small>
        </div>
        <div class="card-body">
            <p class="text-muted mb-3">Останні логи роботи скрипта:</p>
            <pre><?= htmlspecialchars($logContent) ?></pre>
        </div>
    </div>
</div>
</body>
</html>