<?php
// Las dos bases se consultan en el mismo servidor mediante el PDO del SGA.
require_once __DIR__ . '/../db.php';
$pdo_conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo_conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
$pdo_conn->exec('SET NAMES utf8mb4');
