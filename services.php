<?php
require_once("config/connexion.php");
require_once("config/theme.php");
$city_id = filter_input(INPUT_GET, 'city_id', FILTER_VALIDATE_INT) ?: 0;
$type = $_GET['type'] ?? 'both';
$food_type = $_GET['food_type'] ?? '';
$allowedTypes = ['restaurant', 'hotel', 'both'];
$allowedFood = ['', 'seafood', 'traditional', 'international', 'cafe'];
if (!in_array($type, $allowedTypes, true)) $type = 'both';
if (!in_array($food_type, $allowedFood, true)) $food_type = '';

$cityStmt = $pdo->prepare("SELECT nom, couleur_theme FROM destination WHERE id = ?");
$cityStmt->execute([$city_id]);
$city = $cityStmt->fetch(PDO::FETCH_ASSOC);
if (!$city) { http_response_code(404); exit('Destination not found'); }
$cityName = $city['nom'];
$theme = destinationTheme($cityName, $city['couleur_theme'] ?? null);

$sql = "SELECT * FROM services WHERE destination_id = ?";
$params = [$city_id];
if ($type !== 'both') { $sql .= " AND type = ?"; $params[] = $type; }
if ($food_type !== '') { $sql .= " AND food_type = ?"; $params[] = $food_type; }
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Experiences in <?= h($cityName) ?> | Morocco Uncovered</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="site.css">
</head>
<body class="city-page" style="--city-theme:<?= h($theme['color']) ?>;--city-theme-deep:<?= h($theme['deep']) ?>">
<nav class="site-nav py-3"><div class="container d-flex justify-content-between"><a class="brand-mark" href="index.php">Morocco <span>Uncovered</span></a><a class="text-white-50" href="destination.php?id=<?= (int)$city_id ?>">← Back to <?= h($cityName) ?></a></div></nav>
<main class="container py-5">
    <span class="eyebrow">Experiences in <?= h($cityName) ?></span>
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div><h1 class="section-heading mt-2 mb-1">Make your stay memorable</h1><p class="text-secondary mb-0">Find a place that fits your trip.</p></div>
        <?php if ($type === 'restaurant' || $type === 'both'): ?>
        <form method="GET" class="d-flex gap-2 align-items-center">
            <input type="hidden" name="city_id" value="<?= (int)$city_id ?>"><input type="hidden" name="type" value="<?= h($type) ?>">
            <select name="food_type" class="form-select" aria-label="Filter by food preference">
                <option value="">All food</option>
                <option value="seafood" <?= $food_type === 'seafood' ? 'selected' : '' ?>>Seafood</option>
                <option value="traditional" <?= $food_type === 'traditional' ? 'selected' : '' ?>>Traditional Moroccan</option>
                <option value="international" <?= $food_type === 'international' ? 'selected' : '' ?>>International</option>
                <option value="cafe" <?= $food_type === 'cafe' ? 'selected' : '' ?>>Cafe</option>
            </select><button class="btn btn-primary" type="submit">Filter</button>
        </form>
        <?php endif; ?>
    </div>

    <div class="row g-4">
    <?php foreach ($services as $service): ?>
        <div class="col-md-6 col-lg-4"><article class="service-card d-flex flex-column">
            <img src="<?= h($service['image']) ?>" class="service-img" alt="<?= h($service['nom']) ?>">
            <div class="p-4 d-flex flex-column flex-grow-1">
                <span class="meta-pill align-self-start mb-2"><?= h(ucfirst($service['type'])) ?><?= $service['type'] === 'restaurant' && $service['food_type'] ? ' · ' . h(ucfirst($service['food_type'])) : '' ?></span>
                <h2 class="h4 mt-1"><?= h($service['nom']) ?></h2>
                <p class="text-secondary flex-grow-1"><?= h($service['description']) ?></p>
                <div class="d-flex justify-content-between align-items-center"><span class="price"><?= h($service['prix']) ?> DH</span><a href="reservation.php?service_id=<?= (int)$service['id'] ?>" class="btn btn-success">Reserve</a></div>
            </div>
        </article></div>
    <?php endforeach; ?>
    <?php if (!$services): ?><div class="col-12"><div class="panel-card p-5 text-center"><h2 class="form-title">No experiences found</h2><p class="text-secondary mb-0">Try a different category or food preference.</p></div></div><?php endif; ?>
    </div>
</main>
<footer class="site-footer"><div class="container small">Discover Morocco, one city at a time.</div></footer>
</body>
</html>
