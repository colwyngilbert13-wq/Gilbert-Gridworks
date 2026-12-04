<?php
// Home page: a short intro and the 3 newest projects from the database.
require 'includes/db.php';
require_login();
$title = 'Home';
require 'includes/header.php';

$stmt = $pdo->query('SELECT * FROM portfolio_items ORDER BY id DESC LIMIT 3');
$latest = $stmt->fetchAll();
?>
<section class="row align-items-center g-5 mb-5">
  <div class="col-lg-7">
    <h1 class="display-5">Logos that look sharp on a shop sign and a phone screen.</h1>
    <p class="lead text-muted-gg my-4">Gilbert Gridworks designs logos, brand kits and social media templates for small businesses.</p>
    <a class="btn btn-brand btn-lg me-2" href="portfolio.php">See the work</a>
    <a class="btn btn-outline-brand btn-lg" href="contact.php">Start a project</a>
  </div>
  <div class="col-lg-5 text-center">
    <img class="hero-logo" src="images/logo.svg" alt="Gilbert Gridworks logo: a pink G on a grid" width="280" height="280">
  </div>
</section>

<h2 class="h3 mb-4">Latest work</h2>
<div class="row g-4">
  <?php foreach ($latest as $item) { include 'includes/tile.php'; } ?>
</div>
<?php require 'includes/footer.php'; ?>
