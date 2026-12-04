<?php
// One portfolio card. Used by the home page and the portfolio page. Needs $item (one database row).
// The colours come from the database; the big letter is the first letter of the title.
?>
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
