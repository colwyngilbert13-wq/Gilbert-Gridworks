<?php
// Portfolio page: gets every project from MySQL. The filter buttons are handled by js/main.js.
require 'includes/db.php';
require_login();
$title = 'Portfolio';
require 'includes/header.php';

$stmt = $pdo->query('SELECT * FROM portfolio_items ORDER BY id DESC');
$items = $stmt->fetchAll();
?>
<h1 class="mb-4">Portfolio</h1>
<div class="d-flex flex-wrap gap-2 mb-4">
  <button type="button" class="btn btn-outline-brand filter active" data-filter="All">All</button>
  <button type="button" class="btn btn-outline-brand filter" data-filter="Logos">Logos</button>
  <button type="button" class="btn btn-outline-brand filter" data-filter="Branding">Branding</button>
  <button type="button" class="btn btn-outline-brand filter" data-filter="Social Media">Social Media</button>
</div>
<div class="row g-4">
  <?php foreach ($items as $item) { ?>
  <!-- One project card. The colours come from the database; the big letter is the first letter of the title. -->
  <div class="col-md-6 col-lg-4 work" data-cat="<?= e($item['category']) ?>">
    <div class="card gg-card h-100">
      <div class="tile" style="background: linear-gradient(135deg, <?= e($item['color_a']) ?>, <?= e($item['color_b']) ?>);"
           role="img" aria-label="Logo preview for <?= e($item['title']) ?>">
        <span><?= e(substr($item['title'], 0, 1)) ?></span>
      </div>
      <div class="card-body">
        <h3 class="h5"><?= e($item['title']) ?></h3>
        <span class="badge badge-cat"><?= e($item['category']) ?></span>
        <p class="mt-2 mb-0 text-muted-gg"><?= e($item['description']) ?></p>
      </div>
    </div>
  </div>
  <?php } ?>
</div>
<?php require 'includes/footer.php'; ?>
