<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Restaurant System</title>
  <link rel="stylesheet" href="/restaurant-system/assets/css/style.css">
</head>
<body>
<nav class="sidebar">
  <a href="/restaurant-system/dashboard.php">Dashboard</a>
  <a href="/restaurant-system/kot.php">KOT</a>
  <a href="/restaurant-system/billing.php">Billing</a>
  <a href="/restaurant-system/tables.php">Tables</a>
  <a href="/restaurant-system/reports.php">Reports</a>
  <a href="/restaurant-system/admin/menu.php">Admin</a>
</nav>
<main class="main">