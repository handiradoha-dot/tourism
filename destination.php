<?php
require_once("config/connexion.php");
require_once("config/theme.php");
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM destination WHERE id = ?");
$stmt->execute([$id]);
$city = $stmt->fetch();

if(!$city){
    die("City not found");
}
$theme = destinationTheme($city['nom'], $city['couleur_theme'] ?? null);
$cityKey = strtolower(strtr($city['nom'], ['É' => 'e', 'é' => 'e', 'È' => 'e', 'è' => 'e']));
$cityKey = preg_replace('/[^a-z]/', '', $cityKey);
$cityPages = [
    'casablanca' => 'casablanca',
    'rabat' => 'rabat',
    'tanger' => 'tanger',
    'tangier' => 'tanger',
    'tetouan' => 'tetouan',
];
if (isset($cityPages[$cityKey])) {
    $cityPage = __DIR__ . '/cities/' . $cityPages[$cityKey] . '/index.php';
    if (is_file($cityPage)) {
        require $cityPage;
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?= $city['nom'] ?></title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="site.css">
</head>

<body class="city-page" style="--city-theme:<?= htmlspecialchars($theme['color'], ENT_QUOTES, 'UTF-8') ?>;--city-theme-deep:<?= htmlspecialchars($theme['deep'], ENT_QUOTES, 'UTF-8') ?>">

<div class="hero destination-hero" style="--destination-image:url('<?= htmlspecialchars($city['image_principale'], ENT_QUOTES, 'UTF-8') ?>')">
    <div class="container hero-content">
        <a class="btn btn-outline-light btn-sm mb-4" href="index.php">← All destinations</a>
        <span class="eyebrow d-block">Your next stop</span>
        <h1 class="mt-2 mb-0"><?= htmlspecialchars($city['nom'], ENT_QUOTES, 'UTF-8') ?></h1>
    </div>
</div>

<main class="container content-section">

    <div class="row g-5 align-items-start">
    <div class="col-lg-7">
    <span class="eyebrow">Get to know the city</span>
    <h2 class="section-heading mt-2">About <?= htmlspecialchars($city['nom'], ENT_QUOTES, 'UTF-8') ?></h2>
    <p class="text-secondary fs-5"><?= nl2br(htmlspecialchars($city['description'], ENT_QUOTES, 'UTF-8')) ?></p>
    </div>
    <div class="col-lg-5">
    <div class="panel-card p-4 p-md-5">

    <!-- CHOOSE SERVICE TYPE -->
    <span class="eyebrow">Plan your stay</span>
    <h3 class="form-title mt-2">What are you looking for?</h3>
    <p class="text-secondary">Choose an experience to see what this destination has to offer.</p>

    <form action="services.php" method="GET">

        <input type="hidden" name="city_id" value="<?= $city['id'] ?>">

        <fieldset class="mt-4">
            <legend class="form-label">Choose what you’re looking for</legend>
            <div class="row g-2">
                <div class="col-12"><label class="type-choice w-100"><input type="radio" name="type" value="restaurant" required><span><strong>Restaurants</strong><small>Local food and places to eat</small></span></label></div>
                <div class="col-12"><label class="type-choice w-100"><input type="radio" name="type" value="hotel" required><span><strong>Hotels</strong><small>Places to stay in <?= htmlspecialchars($city['nom'], ENT_QUOTES, 'UTF-8') ?></small></span></label></div>
                <div class="col-12"><label class="type-choice w-100"><input type="radio" name="type" value="both" required><span><strong>Both</strong><small>Browse restaurants and hotels together</small></span></label></div>
            </div>
        </fieldset>

        <button class="btn btn-primary mt-3 w-100">Show available options</button>
        
    </form>
    </div></div></div>
</main>
<footer class="site-footer"><div class="container small">Discover Morocco, one city at a time.</div></footer>

</body>
</html>
