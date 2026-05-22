<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo html_escape($title); ?> | BriBooks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7fb; min-height: 100vh; }
        .auth-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .auth-card { width: 100%; max-width: 440px; border: 0; border-radius: 8px; box-shadow: 0 14px 40px rgba(15, 23, 42, .10); }
        label.error { color: #dc3545; font-size: 13px; margin-top: 4px; }
        .form-control.error { border-color: #dc3545; }
    </style>
</head>
<body>
