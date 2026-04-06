<?php
echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Epptec úkol</title>
    <link rel="stylesheet" href="/lib/css/bootstrap.min.css">
</head>
<body>' . "\n";

require_once __DIR__ . '/app/dbSelector.php';

$dbSelector = new DbSelector();

echo $dbSelector->render();
echo '
<script src="/lib/js/bootstrap.bundle.min.js"></script>
</body>
</html>' . "\n";
?>