<?php
require_once __DIR__ . '/config/reservation_security.php';
$service_id = is_scalar($_GET['service_id'] ?? null) ? (int)$_GET['service_id'] : 0;

$errors = [];

// Keep old values if form returns error
$name = is_string($_GET['name'] ?? null) ? $_GET['name'] : '';
$email = is_string($_GET['email'] ?? null) ? $_GET['email'] : '';
$phone = is_string($_GET['phone'] ?? null) ? $_GET['phone'] : '';
$date = is_string($_GET['date'] ?? null) ? $_GET['date'] : '';
$people = is_string($_GET['people'] ?? null) ? $_GET['people'] : '';
$today = (new DateTimeImmutable('today'))->format('Y-m-d');

if (is_string($_GET['error'] ?? null)) {
    $errors = explode("|", $_GET['error']);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reservation</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="site.css">
</head>

<body>

<nav class="site-nav py-3"><div class="container"><a class="brand-mark" href="index.php">Morocco <span>Uncovered</span></a></div></nav>

<main class="container py-5">

<div class="panel-card form-panel">
<span class="eyebrow" style="color:#a95837">Your Morocco experience</span>
<h1 class="form-title mt-2">Request a reservation</h1>
<p class="text-secondary mb-4">Share a few details to continue to your reservation summary.</p>

<!-- ERRORS -->
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?>
            <p class="mb-0"><?= reservationEscape($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form action="review.php" method="POST">

    <input type="hidden" name="service_id" value="<?= $service_id ?>">
    <input type="hidden" name="csrf_token" value="<?= reservationEscape(reservationCsrfToken()) ?>">

    <!-- NAME -->
     <label class="form-label" for="name">Name</label>
    <input type="text"
           id="name" name="name"
           class="form-control mb-2"
           maxlength="50"
           placeholder="Name"
           value="<?= reservationEscape($name) ?>"
           required>

    <!-- EMAIL -->
     <label class="form-label" for="email">Email</label>
    <input type="email"
           id="email"
           name="email"
           class="form-control mb-2"
           maxlength="100"
           placeholder="Email"
           value="<?= reservationEscape($email) ?>"
           required>

    <label class="form-label" for="phone">Phone number</label>
    <input type="tel"
           id="phone" name="phone"
           class="form-control mb-2"
           maxlength="16"
           placeholder="+212600000000"
           pattern="\+[1-9][0-9]{7,14}"
           title="Use international format, for example +212600000000"
           value="<?= reservationEscape($phone) ?>"
           autocomplete="tel"
           required>

    <!-- DATE -->
     <label class="form-label" for="date">Reservation date</label>
    <input type="date"
           id="date" name="date"
           class="form-control mb-2"
           min="<?= htmlspecialchars($today, ENT_QUOTES, 'UTF-8') ?>"
           value="<?= reservationEscape($date) ?>"
           required>

    <!-- PEOPLE -->
     <label class="form-label" for="people">Number of people</label>
    <input type="number"
           id="people" name="people"
           class="form-control mb-2"
           min="1"
           max="20"
           step="1"
           value="<?= reservationEscape($people) ?>"
           required>

    <button class="btn btn-primary w-100 mt-3">Review reservation</button>

</form>

</div>
</main>
<footer class="site-footer"><div class="container small">Discover Morocco, one city at a time.</div></footer>

</body>
</html>
