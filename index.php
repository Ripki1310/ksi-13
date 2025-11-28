<?php
// Simple Index Page Template

declare(strict_types=1);

// Configuration
$title = "Welcome to My PHP App";

?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #333; }
    </style>
</head>
<body>
    <h1><?php echo htmlspecialchars($title); ?></h1>
    <p>Halaman index.php berhasil dibuat.</p>
</body>
</html>
