<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'SAMS') ?></title>
    <link rel="stylesheet" href="/SAMS/assets/css/style.css">
</head>
<body>
<div class="app-shell">
