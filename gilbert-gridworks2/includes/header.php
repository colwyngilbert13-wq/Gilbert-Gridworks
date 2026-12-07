<?php
// The top of every page: <head>, the logo and the menu. Set $title before including this file.
$page = basename($_SERVER['PHP_SELF']);   // which page we are on, used to highlight the menu
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | Gilbert Gridworks</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg gg-nav">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <img src="images/logo.svg" width="36" height="36" alt="Gilbert Gridworks logo"> Gilbert Gridworks
    </a>
    <?php if (isset($_SESSION['user_id'])) { ?>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Open menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link <?php if ($page == 'index.php') echo 'active'; ?>" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link <?php if ($page == 'services.php') echo 'active'; ?>" href="services.php">Services</a></li>
        <li class="nav-item"><a class="nav-link <?php if ($page == 'portfolio.php') echo 'active'; ?>" href="portfolio.php">Portfolio</a></li>
        <li class="nav-item"><a class="nav-link <?php if ($page == 'about.php') echo 'active'; ?>" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link <?php if ($page == 'contact.php') echo 'active'; ?>" href="contact.php">Contact</a></li>
        <?php if ($_SESSION['is_admin'] == 1) { ?>
        <li class="nav-item"><a class="nav-link <?php if ($page == 'admin.php') echo 'active'; ?>" href="admin.php">Admin</a></li>
        <?php } ?>
        <li class="nav-item"><a class="nav-link" href="logout.php">Log out</a></li>
      </ul>
    </div>
    <?php } ?>
  </div>
</nav>
<main class="container py-5">
