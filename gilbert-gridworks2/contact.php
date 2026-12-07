<?php
// Contact page: checks the form, then saves the message in the database.
require 'includes/db.php';
require_login();

$message = '';
$name = $email = $text = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $text = trim($_POST['message']);

    if ($name == '' || $text == '') {
        $message = 'Please fill in every field.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
    } else {
        // The ? marks are filled in separately, so no one can sneak in SQL code (SQL injection).
        $stmt = $pdo->prepare('INSERT INTO messages (name, email, message) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $text]);
        $message = 'Message sent! Colwyn will reply by email.';
        $name = $email = $text = '';   // empty the form
    }
}

$title = 'Contact';
require 'includes/header.php';
?>
<div class="row justify-content-center"><div class="col-lg-7">
  <h1 class="mb-4">Start a project</h1>
  <?php if ($message != '') { ?><div class="alert alert-info"><?= e($message) ?></div><?php } ?>
  <form method="post" class="check">
    <div class="mb-3">
      <label class="form-label" for="name">Your name</label>
      <input class="form-control" id="name" name="name" maxlength="80" required value="<?= e($name) ?>">
      <div class="invalid-feedback">Please enter your name.</div>
    </div>
    <div class="mb-3">
      <label class="form-label" for="email">Email</label>
      <input class="form-control" type="email" id="email" name="email" required value="<?= e($email) ?>">
      <div class="invalid-feedback">Please enter your email.</div>
    </div>
    <div class="mb-3">
      <label class="form-label" for="message">What does your business need?</label>
      <textarea class="form-control" id="message" name="message" rows="5" required><?= e($text) ?></textarea>
      <div class="invalid-feedback">Please write a message.</div>
    </div>
    <button class="btn btn-brand" type="submit">Send message</button>
  </form>
</div></div>
<?php require 'includes/footer.php'; ?>
