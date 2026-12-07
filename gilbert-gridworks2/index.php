<?php
// Home page: a short intro and three things the studio does.
require 'includes/db.php';
require_login();
$title = 'Home';
require 'includes/header.php';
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

<h2 class="h3 mb-4">What I make</h2>
<div class="row g-4">
  <div class="col-md-4"><div class="card gg-card h-100"><div class="card-body">
    <h3 class="h5">Logos</h3>
    <p class="mb-0 text-muted-gg">Simple marks that stay clear on a shop door or a tiny profile picture.</p>
  </div></div></div>
  <div class="col-md-4"><div class="card gg-card h-100"><div class="card-body">
    <h3 class="h5">Brand kits</h3>
    <p class="mb-0 text-muted-gg">Colours, fonts and rules so your business always looks the same.</p>
  </div></div></div>
  <div class="col-md-4"><div class="card gg-card h-100"><div class="card-body">
    <h3 class="h5">Social media</h3>
    <p class="mb-0 text-muted-gg">Post and story templates you can reuse every week.</p>
  </div></div></div>
</div>
<?php require 'includes/footer.php'; ?>
