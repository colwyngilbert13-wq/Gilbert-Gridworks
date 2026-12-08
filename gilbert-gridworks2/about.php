<?php
require 'includes/db.php';
require_login();
$title = 'About';
require 'includes/header.php';
?>
<div class="row g-5">
  <div class="col-lg-7">
    <h1 class="mb-4">About Colwyn Gilbert </h1>
    <p>I'm Colwyn Gilbert, the designer behind Gilbert Gridworks. I play games in every genre: shooters, RPGs, racing, sandbox and sports. Good game screens use clear shapes and strong contrast so players can act fast.</p>
    <p>I use the same idea for small businesses. A logo has to be easy to read on a shop door, a delivery bag or a phone, so I design on a grid and test every logo at a small size.</p>
    <p>I often pick colours with <a href="https://color.adobe.com" target="_blank" rel="noopener">Adobe Color</a> and check the contrast before showing a client.</p>
    <a class="btn btn-brand" href="contact.php">Work with me</a>
  </div>
  <div class="col-lg-5">
    <div class="card gg-card"><div class="card-body">
      <h2 class="h5">What games taught me</h2>
      <ul class="mb-0">
        <li>Shooters: be clear under pressure</li>
        <li>RPGs: a world needs one consistent look</li>
        <li>Racing: speed comes from simple shapes</li>
        <li>Sandbox games: build, test, rebuild</li>
        <li>Sports games: every team needs a badge people know</li>
      </ul>
    </div></div>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
