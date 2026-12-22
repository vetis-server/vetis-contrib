<?php
$rawQuery = $_GET['name'] ?? '';
$query = is_string($rawQuery) ? $rawQuery : '';
$safeQuery = htmlspecialchars($query, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<html>
    <head>
        <title>Hello from PHP</title>
    </head>
    <body>
        <p>Hi!<?= $safeQuery ?></p>
    </body>
<html>