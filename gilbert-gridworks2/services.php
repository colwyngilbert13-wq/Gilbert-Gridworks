<?php
// Services page: three packages. Prices are made up because the studio is fictional.
require 'includes/db.php';
require_login();
$title = 'Services';
require 'includes/header.php';
?>
<h1 class="mb-2">Services</h1>
<p class="lead text-muted-gg mb-5">Pick a package, or ask for something in between.</p>
<div class="row g-4">
  <div class="col-md-4">
    <div class="card gg-card h-100"><div class="card-body d-flex flex-column">
      <h2 class="h4">Starter Logo</h2>
      <p class="price">$120</p>
      <p class="text-muted-gg">One logo, three ideas to choose from, and two rounds of changes.</p>
      <a class="btn btn-outline-brand mt-auto" href="contact.php" data-bs-toggle="tooltip" data-bs-title="You get PNG and SVG files in light and dark versions.">Ask about this</a>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card gg-card h-100"><div class="card-body d-flex flex-column">
      <h2 class="h4">Brand Kit</h2>
      <p class="price">$350</p>
      <p class="text-muted-gg">A logo plus colours, fonts and simple rules for using them.</p>
      <a class="btn btn-outline-brand mt-auto" href="contact.php" data-bs-toggle="tooltip" data-bs-title="Includes a one-page style guide you can give to a printer.">Ask about this</a>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card gg-card h-100"><div class="card-body d-flex flex-column">
      <h2 class="h4">Full Identity</h2>
      <p class="price">$700</p>
      <p class="text-muted-gg">Brand kit plus 12 social media templates and signage artwork.</p>
      <a class="btn btn-outline-brand mt-auto" href="contact.php" data-bs-toggle="tooltip" data-bs-title="Best for a new business that is about to open.">Ask about this</a>
    </div></div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
