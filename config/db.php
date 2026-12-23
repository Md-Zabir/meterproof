<?php
// XAMPP defaults. Change if your MySQL user or password differs.
$pdo = new PDO('mysql:host=localhost;dbname=meterproof_db;charset=utf8mb4', getenv('MP_USER') ?: 'root', getenv('MP_PASS') ?: '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]);
