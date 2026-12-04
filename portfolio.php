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
  <?php foreach ($items as $item) { include 'includes/tile.php'; } ?>
</div>
<?php require 'includes/footer.php'; ?>
