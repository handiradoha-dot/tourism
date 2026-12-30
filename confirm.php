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

$validation = validateReservation($_POST);
if ($validation['errors']) {
    $query = http_build_query([
        'service_id' => $_POST['service_id'] ?? '',
        'name' => $_POST['name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'date' => $_POST['date'] ?? '',
        'people' => $_POST['people'] ?? '',
        'error' => implode('|', $validation['errors']),
    ]);
    header('Location: reservation.php?' . $query);
    exit;
}

$data = $validation['data'];
require_once __DIR__ . '/config/connexion.php';
try {
    $stmt = $pdo->prepare("INSERT INTO reservations
        (service_id, name, email, phone, date_reservation, people)
        VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['service_id'],
        $data['name'],
        $data['email'],
        $data['phone'],
        $data['date'],
        $data['people'],
    ]);
} catch (PDOException $exception) {
    error_log('Reservation save failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('We could not save the reservation. Please make sure the reservations table has a phone column, then try again.');
}

session_regenerate_id(true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="5;url=index.php">
    <title>Reservation confirmed | Morocco Uncovered</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="site.css">
</head>
<body>
    <nav class="site-nav py-3"><div class="container"><a class="brand-mark" href="index.php">Morocco <span>Uncovered</span></a></div></nav>
    <main class="container py-5">
        <section class="panel-card confirmation-card text-center">
            <div class="confirmation-mark" aria-hidden="true">✓</div>
            <p class="eyebrow">All set</p>
            <h1 class="form-title">Reservation confirmed</h1>
            <p class="text-secondary">Your reservation has been saved. You’ll return to the home page in 5 seconds.</p>
            <a class="btn btn-primary mt-2" href="index.php">Return home now</a>
        </section>
    </main>
</body>
</html>
