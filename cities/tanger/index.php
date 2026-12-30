<?php
if (!isset($city['id'])) { header('Location: ../../index.php'); exit; }
$cityId = (int)$city['id'];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Marées de Tanger — La Sirène du Nord</title>
  <link rel="stylesheet" href="cities/tanger/index.css" />
</head>
<body>
  <header class="site-header">
    <nav class="nav container">
      <div class="brand">
        <a href="#" class="logo">Marées de Tanger</a>
        <p class="tagline">La Sirène du  — visites comfortablement</p>
      </div>

      <button class="menu-toggle" aria-label="Ouvrir le menu">☰</button>

      <ul class="nav-links">
        <li><a href="#home">Accueil</a></li>
        <li><a href="#decouvrir">Découvrir</a></li>
        <li><a href="#manger">Manger</a></li>
      </ul>
    </nav>

    <section id="home" class="hero">
      <div class="hero-inner container">
        <h1>Explorez Tanger avec douceur</h1>
        <p class="lead">Votre confort est notre priorité — visites guidées, itinéraires privés et expériences locales conçues pour vous.</p>
        <a class="btn primary" href="#decouvrir">Commencer l'aventure</a>
      </div>
    </section>
  </header>

  <main>
    <section id="decouvrir" class="section container">
      <h2>Découvrir Tanger</h2>
      <p class="section-sub">Des lieux incontournables, des promenades pensées pour votre confort — nous prenons soin de chaque détail.</p>

      <div class="grid cards">
        <!-- Card: Kasbah -->
        <article class="card">
          <img src="cities/tanger/cardkasba.jpeg" alt="Kasbah de Tanger" />
          <div class="card-body">
            <h3>Kasbah de Tanger</h3>
            <p class="short">Perchée au sommet, la Kasbah offre une vue imprenable et des ruelles historiques.</p>
          </div>
          <div class="card-overlay">
            <p>Visite guidée incluse — <strong>Nous offrons aussi cette visite dans notre programme.</strong> Promenades adaptées et audioguide en option.</p>
            <div class="links">
              <a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=Kasbah+Tanger">📍 Localisation</a>
              <a class="btn outline" target="_blank" rel="noopener" href="https://fr.wikipedia.org/wiki/Sp%C3%A9cial:Search?search=Kasbah+Tanger">📘 Plus d'infos</a>
            </div>
          </div>
        </article>

        <!-- Card: Cap Spartel -->
        <article class="card">
          <img src="cities/tanger/capspartel.jpeg" alt="Cap Spartel" />
          <div class="card-body">
            <h3>Cap Spartel</h3>
            <p class="short">Point de rencontre entre la Méditerranée et l'Atlantique, coucher de soleil garanti.</p>
          </div>
          <div class="card-overlay">
            <p>Excursion panoramique incluse — <strong>Nous offrons aussi cette visite dans notre programme.</strong> Transport et guide disponibles.</p>
            <div class="links">
              <a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=Cap+Spartel">📍 Localisation</a>
              <a class="btn outline" target="_blank" rel="noopener" href="https://fr.wikipedia.org/wiki/Sp%C3%A9cial:Search?search=Cap+Spartel">📘 Plus d'infos</a>
            </div>
          </div>
        </article>

        <!-- Card: Grottes d'Hercule -->
        <article class="card">
          <img src="cities/tanger/hercules.jpeg" alt="Grottes d'Hercule" />
          <div class="card-body">
            <h3>Grottes d'Hercule</h3>
            <p class="short">Mythes et formations marines — un lieu à ne pas manquer.</p>
          </div>
          <div class="card-overlay">
            <p>Visite guidée & accès prioritaire possible — <strong>Nous offrons aussi cette visite dans notre programme.</strong></p>
            <div class="links">
              <a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=Grotte+Hercule+Tanger">📍 Localisation</a>
              <a class="btn outline" target="_blank" rel="noopener" href="https://fr.wikipedia.org/wiki/Sp%C3%A9cial:Search?search=Grotte+d%27Hercule">📘 Plus d'infos</a>
            </div>
          </div>
        </article>

        <!-- Card: Médina -->
        <article class="card">
          <img src="cities/tanger/medina.jpeg" alt="Médina de Tanger" />
          <div class="card-body">
            <h3>Médina</h3>
            <p class="short">Labyrinthe vivant : marchés, artisans et cafés traditionnels.</p>
          </div>
          <div class="card-overlay">
            <p>Balade culturelle sur mesure — <strong>Nous offrons aussi cette visite dans notre programme.</strong> Itinéraires adaptés aux familles.</p>
            <div class="links">
              <a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=Medina+Tanger">📍 Localisation</a>
              <a class="btn outline" target="_blank" rel="noopener" href="https://fr.wikipedia.org/wiki/Sp%C3%A9cial:Search?search=M%C3%A9dina+Tanger">📘 Plus d'infos</a>
            </div>
          </div>
        </article>

        <!-- Card: Plage Achakkar -->
        <article class="card">
          <img src="cities/tanger/achakar.jpeg" alt="Plage Achakkar" />
          <div class="card-body">
            <h3>Plage Achakkar</h3>
            <p class="short">Sable fin et atmosphère détendue — parfait pour les familles.</p>
          </div>
          <div class="card-overlay">
            <p>Journée plage organisée — <strong>Nous offrons aussi cette visite dans notre programme.</strong> Serviettes & transports disponibles.</p>
            <div class="links">
              <a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=Plage+Achakkar+Tanger">📍 Localisation</a>
              <a class="btn outline" target="_blank" rel="noopener" href="https://fr.wikipedia.org/wiki/Sp%C3%A9cial:Search?search=Plage+Achakkar">📘Plus d'infos</a>
            </div>
          </div>
        </article>

        <!-- Card: Mnar Park -->
        <article class="card">
          <img src="cities/tanger/mnar park.jpeg" alt="Parc de Mnar" />
          <div class="card-body">
            <h3>Parc de Mnar</h3>
            <p class="short">Promenades vertes et vues sur la baie — détente garantie.</p>
          </div>
          <div class="card-overlay">
            <p>Balade nature incluse — <strong>Nous offrons aussi cette visite dans notre programme.</strong> Idéal pour les familles et le repos.</p>
            <div class="links">
              <a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=Parc+Mnar+Tanger">📍 Localisation</a>
              <a class="btn outline" target="_blank" rel="noopener" href="https://fr.wikipedia.org/wiki/Sp%C3%A9cial:Search?search=Parc+Mnar+Tanger">📘 Plus d'infos</a>
            </div>
          </div>
        </article>
      </div>
    </section>

    <!-- Manger Section -->
    <section id="manger" class="section pale container">
      <h2>Manger à Tanger — Nos recommandations</h2>
      <p class="section-sub">Des expériences culinaires sélectionnées pour plaire à tous les goûts.</p>

      <div class="grid three-cards">
        <article class="eat-card">
          <img src="cities/tanger/eat.jpeg" alt="Le Saveur de Poisson" />
          <div class="eat-body">
            <h3>Le Saveur de Poisson</h3>
            <p>Spécialités marines fraîches — <em>Fait partie de nos recommandations dans les circuits gourmands.</em></p>
          </div>
        </article>

        <article class="eat-card">
          <img src="cities/tanger/la vue.jpeg" alt="El Morocco Club" />
          <div class="eat-body">
            <h3>La Vue</h3>
            <p>Ambiance raffinée et plats modernes — <em>Option idéale pour une soirée élégante.</em></p>
          </div>
        </article>

        <article class="eat-card">
          <img src="cities/tanger/cafehafa.jpeg" alt="Café Hafa" />
          <div class="eat-body">
            <h3>Café Hafa</h3>
            <p>Vue sur la baie et thé à la menthe traditionnel — <em>Expérience locale incontournable.</em></p>
          </div>
        </article>
      </div>
    </section>

  
    <section id="reserver" class="section container booking-section">
      <div class="booking-panel">
        <p class="booking-kicker">Plan your stay</p>
        <h2>Choose what to book in Tanger</h2>
        <p class="booking-intro">Choose a category to see available places, then select the one you want to reserve.</p>
        <form class="booking-choice-form" action="services.php" method="get">
          <input type="hidden" name="city_id" value="<?= (int)$cityId ?>">
          <div class="booking-options">
            <label class="booking-option"><input type="radio" name="type" value="restaurant" required><span><strong>Restaurants</strong><small>Browse restaurants and local food</small></span></label>
            <label class="booking-option"><input type="radio" name="type" value="hotel" required><span><strong>Hotels</strong><small>Find a hotel in Tanger</small></span></label>
            <label class="booking-option"><input type="radio" name="type" value="both" required><span><strong>Both</strong><small>Browse restaurants and hotels</small></span></label>
          </div>
          <button class="booking-submit" type="submit">Show available places</button>
        </form>
      </div>
    </section>

  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <p>© <span id="year"></span> Marées de Tanger — La Sirène du Nord</p>
      <p class="small">dohahandira@gmail.com <br> BENHAMMANLECHHAB AMAL@gmail.com</p>
    </div>
  </footer>

  <script>
    // année dans le footer + menu mobile
    document.getElementById('year').textContent = new Date().getFullYear();
    const toggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');
    toggle.addEventListener('click', () => navLinks.classList.toggle('open'));
  </script>
</body>
</html>
