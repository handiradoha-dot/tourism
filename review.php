<?php
require_once __DIR__ . '/config/reservation_security.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!reservationCsrfIsValid($_POST['csrf_token'] ?? null)) {
    http_response_code(400);
    exit('This form expired. Please start your reservation again.');
}

if (isset($_POST['cancel'])) {
    header('Location: index.php');
    exit;
}

$validation = validateReservation($_POST);
$errors = $validation['errors'];

if ($errors) {
    $values = is_array($_POST) ? $_POST : [];
    $query = http_build_query([
        'service_id' => $values['service_id'] ?? '',
        'name' => $values['name'] ?? '',
        'email' => $values['email'] ?? '',
        'phone' => $values['phone'] ?? '',
        'date' => $values['date'] ?? '',
        'people' => $values['people'] ?? '',
        'error' => implode('|', $errors),
    ]);
    header('Location: reservation.php?' . $query);
    exit;
}

$data = $validation['data'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Review reservation | Morocco Uncovered</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="site.css">
</head>
<body>
<nav class="site-nav py-3"><div class="container"><a class="brand-mark" href="index.php">Morocco <span>Uncovered</span></a></div></nav>
<main class="container py-5">
    <section class="panel-card form-panel">
        <span class="eyebrow" style="color:#a95837">Final step</span>
        <h1 class="form-title mt-2">Review your reservation</h1>
        <p class="text-secondary mb-4">Check your details, then confirm your reservation.</p>
        <div class="rounded-3 p-3 mb-4" style="background:#f7f3eb">
            <p><strong>Name:</strong> <?= reservationEscape($data['name']) ?></p>
            <p><strong>Email:</strong> <?= reservationEscape($data['email']) ?></p>
            <p><strong>Phone:</strong> <?= reservationEscape($data['phone']) ?></p>
            <p><strong>Date:</strong> <?= reservationEscape($data['date']) ?></p>
            <p class="mb-0"><strong>People:</strong> <?= reservationEscape($data['people']) ?></p>
        </div>

        <form action="confirm.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?= reservationEscape(reservationCsrfToken()) ?>">
            <?php foreach ($data as $key => $value): ?>
                <input type="hidden" name="<?= reservationEscape($key) ?>" value="<?= reservationEscape($value) ?>">
            <?php endforeach; ?>
            <button class="btn btn-success w-100" type="submit">Confirm reservation</button>
        </form>

        <div class="d-flex gap-2 mt-3">
            <form action="reservation.php" method="GET" class="flex-fill">
                <?php foreach ($data as $key => $value): ?>
                    <input type="hidden" name="<?= reservationEscape($key) ?>" value="<?= reservationEscape($value) ?>">
                <?php endforeach; ?>
                <button class="btn btn-outline-secondary w-100" type="submit">Edit details</button>
            </form>
            <form method="POST" action="review.php" class="flex-fill">
                <input type="hidden" name="csrf_token" value="<?= reservationEscape(reservationCsrfToken()) ?>">
                <button class="btn btn-outline-danger w-100" name="cancel" value="1" type="submit">Cancel</button>
            </form>
        </div>
    </section>
</main>
<footer class="site-footer"><div class="container small">Discover Morocco, one city at a time.</div></footer>
</body>
</html>
