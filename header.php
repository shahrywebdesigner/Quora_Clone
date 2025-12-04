<?php
// header.php
session_start();
require_once __DIR__ . '/config/db.php';

function isLogged() {
    return isset($_SESSION['user_id']);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Quora Clone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-white shadow-sm" style="background:#fff;">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="assets/logo.png" alt="logo" width="36" class="me-2"> <strong style="color:#b92b27;">Qure</strong>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <?php if(isLogged()): ?>
          <li class="nav-item"><a class="nav-link" href="ask-question.php">Ask</a></li>
          <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
          <?php if($_SESSION['is_admin']): ?><li class="nav-item"><a class="nav-link" href="dashboard.php">Admin</a></li><?php endif; ?>
          <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="signup.php">Signup</a></li>
          <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container py-4">
