<?php
require_once __DIR__ . '/handle.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$postedMessage = $_POST['message'] ?? '';
$message = is_string($postedMessage) ? trim($postedMessage) : '';
$error = $message === '';

if ($error) {
    http_response_code(400);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả gửi thông báo</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px;
            background: linear-gradient(135deg, #eaf5ff 0%, #f5f2ff 55%, #e8fbf6 100%);
            font-family: Arial, sans-serif;
        }

        .result-card {
            width: min(100%, 400px);
            padding: 28px;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h1 {
            margin: 0 0 20px;
            color: #1f2937;
            font-size: 24px;
        }

        .result-message {
            margin: 0 0 20px;
            color: #374151;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .error {
            color: #b91c1c;
        }

        a {
            color: #2563eb;
        }
    </style>
</head>
<body>
    <main class="result-card">
        <h1>Kết quả</h1>
        <?php if ($error): ?>
            <p class="result-message error">Vui lòng nhập email hoặc tin nhắn.</p>
        <?php else: ?>
            <p class="result-message">
                <?php
                $notification = filter_var($message, FILTER_VALIDATE_EMAIL)
                    ? new EmailNotification()
                    : new SMSNotification();
                $notification->send($message);
                ?>
            </p>
        <?php endif; ?>
        <a href="index.php">Quay lại</a>
    </main>
</body>
</html>