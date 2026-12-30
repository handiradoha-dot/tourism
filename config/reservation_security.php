<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function reservationCsrfToken(): string
{
    if (empty($_SESSION['reservation_csrf'])) {
        $_SESSION['reservation_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['reservation_csrf'];
}

function reservationCsrfIsValid($token): bool
{
    return is_string($token)
        && isset($_SESSION['reservation_csrf'])
        && hash_equals($_SESSION['reservation_csrf'], $token);
}

function validateReservation(array $input): array
{
    $errors = [];
    $scalar = static function ($value): string {
        return is_string($value) || is_numeric($value) ? trim((string)$value) : '';
    };

    $serviceId = $scalar($input['service_id'] ?? '');
    $name = $scalar($input['name'] ?? '');
    $email = $scalar($input['email'] ?? '');
    $phone = $scalar($input['phone'] ?? '');
    $date = $scalar($input['date'] ?? '');
    $peopleText = $scalar($input['people'] ?? '');
    $phone = preg_replace('/[\s().-]+/', '', $phone);

    if (!preg_match('/^[1-9][0-9]*$/', $serviceId)) {
        $errors[] = 'Invalid service selection.';
    }
    if (!preg_match("/^[\p{L}][\p{L} '\-]{1,48}[\p{L}]$/u", $name)) {
        $errors[] = 'Enter a valid name (3 to 50 letters).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors[] = 'Enter a valid email address.';
    }
    if (!preg_match('/^\+[1-9][0-9]{7,14}$/', $phone)) {
        $errors[] = 'Enter your phone number with country code, for example +212600000000.';
    }

    $parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    $dateErrors = DateTimeImmutable::getLastErrors();
    if (!$parsedDate
        || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))
        || $parsedDate->format('Y-m-d') !== $date) {
        $errors[] = 'Enter a valid reservation date.';
    } elseif ($parsedDate < new DateTimeImmutable('today')) {
        $errors[] = 'Reservation date cannot be in the past.';
    }

    if (!preg_match('/^[0-9]+$/', $peopleText) || (int)$peopleText < 1 || (int)$peopleText > 20) {
        $errors[] = 'Number of people must be between 1 and 20.';
    }

    return [
        'errors' => $errors,
        'data' => [
            'service_id' => (int)$serviceId,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'date' => $date,
            'people' => (int)$peopleText,
        ],
    ];
}

function reservationEscape($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
