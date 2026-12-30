<?php
require_once("config/connexion.php");
require_once("config/theme.php");

// Get search value
$search = $_GET['search'] ?? '';

// Prepare query
if (!empty($search)) {
    $stmt = $pdo->prepare("
        SELECT *
        FROM destination
        WHERE nom LIKE :search
        ORDER BY nom
    ");
    $stmt->execute([
        'search' => '%' . $search . '%'
    ]);
} else {
    $stmt = $pdo->query("
        SELECT *
        FROM destination
        ORDER BY nom
    ");
}

$destinations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Morocco Tourism</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="site.css">
</head>

<body>

<nav class="site-nav py-3">
    <div class="container"><a class="brand-mark" href="index.php">Morocco <span>Uncovered</span></a></div>
</nav>

<header class="hero home-hero">
    <div class="container hero-content">
        <span class="eyebrow">A journey through Morocco</span>
        <h1 class="mt-3">Find your next unforgettable escape.</h1>
        <p class="mt-3">Explore vibrant cities, local flavors and places worth the journey.</p>
        <div class="search-panel mt-4">
            <form method="GET" class="d-flex gap-2">
                <input type="search" name="search" class="form-control" placeholder="Which city would you like to discover?" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>" aria-label="Search destinations">
                <button class="btn btn-primary px-4" type="submit">Explore</button>
            </form>
        </div>
    </div>
</header>

<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
        <div><span class="eyebrow" style="color:#a95837">Places to go</span><h2 class="section-heading mb-0">Explore our destinations</h2></div>
        <span class="text-secondary"><?= count($destinations) ?> destinations</span>
    </div>
    <div class="row g-4">

        <?php if (count($destinations) > 0): ?>
            <?php foreach($destinations as $city): ?>
            <?php $cityTheme = destinationTheme($city['nom'], $city['couleur_theme'] ?? null); ?>

            <div class="col-md-6 col-lg-3">

                <a href="destination.php?id=<?= $city['id'] ?>">

                    <div class="city-card">

                        <img
                            src="<?= $city['image_principale'] ?>"
                            class="card-img-top city-img"
                            alt="<?= htmlspecialchars($city['nom'], ENT_QUOTES, 'UTF-8') ?>"
                        >

                        <div
                            class="theme-line"
                            style="background:<?= htmlspecialchars($cityTheme['color'], ENT_QUOTES, 'UTF-8') ?>"
                        ></div>

                        <div class="card-body">

                            <h5 class="city-name">
                                <?= htmlspecialchars($city['nom'], ENT_QUOTES, 'UTF-8') ?>
                            </h5>

                            <p class="card-text">
                                <?= htmlspecialchars(mb_substr($city['description'],0,100), ENT_QUOTES, 'UTF-8') ?>…
                            </p>

                        </div>

                    </div>

                </a>

            </div>

            <?php endforeach; ?>
        <?php else: ?>

            <div class="text-center">
                <p>No cities found.</p>
            </div>

        <?php endif; ?>

    </div>
</div>

<footer class="site-footer"><div class="container small">Discover Morocco, one city at a time.</div></footer>

</body>
</html>
