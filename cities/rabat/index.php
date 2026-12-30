<?php
if (!isset($city['id'])) { header('Location: ../../index.php'); exit; }
$cityId = (int)$city['id'];
?>
﻿<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="description" content="Découvrez Rabat : la Kasbah des Oudayas, la médina, la Tour Hassan et les meilleures adresses de la capitale marocaine." />
  <title>Escales de Rabat — La capitale côté océan</title>
  <link rel="stylesheet" href="cities/rabat/index.css" />
</head>
<body>
  <header class="site-header">
    <nav class="nav container" aria-label="Navigation principale">
      <div class="brand">
        <a href="index.php" class="logo">Escales de Rabat</a>
        <p class="tagline">La capitale côté océan — visites douces & sur mesure</p>
      </div>
      <button class="menu-toggle" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="nav-links">☰</button>
      <ul class="nav-links" id="nav-links">
        <li><a href="#home">Accueil</a></li>
        <li><a href="#decouvrir">Découvrir</a></li>
        <li><a href="#manger">Manger</a></li>
      </ul>
    </nav>
    <section id="home" class="hero">
      <div class="hero-inner container">
        <p class="eyebrow">Entre histoire, jardins et Atlantique</p>
        <h1>Explorez Rabat à votre rythme</h1>
        <p class="lead">Une capitale élégante et vivante, des ruelles des Oudayas aux jardins paisibles. Nous imaginons des visites adaptées à vos envies.</p>
        <a class="btn primary" href="#decouvrir">Commencer l'aventure <span aria-hidden="true">→</span></a>
      </div>
    </section>
  </header>

  <main>
    <section id="decouvrir" class="section container">
      <p class="eyebrow">Nos incontournables</p>
      <h2>Découvrir Rabat</h2>
      <p class="section-sub">Patrimoine, océan et art de vivre : composez votre journée avec nos lieux préférés.</p>
      <div class="grid cards">
        <article class="card">
          <img src="https://images.unsplash.com/photo-1562835155-7c3c7a6c51e0?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Ruelle blanche et bleue de la Kasbah des Oudayas" loading="lazy" />
          <div class="card-body"><h3>Kasbah des Oudayas</h3><p class="short">Ruelles bleues et blanches, jardins andalous et vue sur l'embouchure du Bouregreg.</p></div>
          <div class="card-overlay"><p>Une promenade pleine de charme au cœur de l'un des quartiers les plus emblématiques de Rabat.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Kasbah+des+Oudayas+Rabat">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://fr.wikipedia.org/wiki/Kasbah_des_Oudayas">📘 Plus d'infos</a></div></div>
        </article>
        <article class="card">
          <img src="https://images.unsplash.com/photo-1597212618440-806262de4f6b?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Architecture historique marocaine" loading="lazy" />
          <div class="card-body"><h3>Tour Hassan & Mausolée</h3><p class="short">Un minaret inachevé et un mausolée remarquable, au cœur de l'histoire du Maroc.</p></div>
          <div class="card-overlay"><p>Découvrez l'ensemble monumental et ses arcades de pierre lors d'une visite guidée.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Tour+Hassan+Rabat">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://fr.wikipedia.org/wiki/Tour_Hassan">📘 Plus d'infos</a></div></div>
        </article>
        <article class="card">
          <img src="https://images.unsplash.com/photo-1548013146-72479768bada?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Ornements et mosaïques de l'architecture marocaine" loading="lazy" />
          <div class="card-body"><h3>Chellah</h3><p class="short">Un site historique paisible où vestiges antiques et jardins se rencontrent.</p></div>
          <div class="card-overlay"><p>Flânez parmi les ruines et les jardins de cette nécropole chargée d'histoire.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Chellah+Rabat">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://fr.wikipedia.org/wiki/Chellah">📘 Plus d'infos</a></div></div>
        </article>
        <article class="card">
          <img src="https://images.unsplash.com/photo-1539020140153-e479b8c22e70?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Rue animée dans une médina marocaine" loading="lazy" />
          <div class="card-body"><h3>Médina de Rabat</h3><p class="short">Artisans, échoppes et petites adresses se cachent dans ses ruelles animées.</p></div>
          <div class="card-overlay"><p>Partez à la rencontre des artisans et découvrez les saveurs du marché avec un guide local.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Medina+Rabat">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://fr.wikipedia.org/wiki/M%C3%A9dina_de_Rabat">📘 Plus d'infos</a></div></div>
        </article>
        <article class="card">
          <img src="https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Vagues de l'océan Atlantique" loading="lazy" />
          <div class="card-body"><h3>Plage & Corniche</h3><p class="short">L'air marin, les vagues de l'Atlantique et une belle promenade au coucher du soleil.</p></div>
          <div class="card-overlay"><p>Profitez du bord de mer et des points de vue sur l'océan, à quelques minutes du centre.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Plage+de+Rabat">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Corniche+Rabat">🌊 La corniche</a></div></div>
        </article>
        <article class="card">
          <img src="https://images.unsplash.com/photo-1470252649378-9c29740c9fa8?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Jardin verdoyant sous la lumière du matin" loading="lazy" />
          <div class="card-body"><h3>Jardin d'Essais</h3><p class="short">Une parenthèse verte entre palmiers, allées ombragées et plantes du monde entier.</p></div>
          <div class="card-overlay"><p>Un jardin botanique paisible, idéal pour ralentir et profiter d'une balade en famille.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Jardin+d%27Essais+Botaniques+Rabat">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/search?q=Jardin+d%27Essais+Botaniques+Rabat">📘 Plus d'infos</a></div></div>
        </article>
      </div>
    </section>

    <section id="manger" class="section pale">
      <div class="container">
        <p class="eyebrow">À table</p><h2>Manger à Rabat</h2>
        <p class="section-sub">Quelques idées pour savourer la cuisine marocaine et les belles tables de la ville.</p>
        <div class="grid three-cards">
          <article class="eat-card"><img src="https://images.unsplash.com/photo-1541518763669-27fef04b14ea?auto=format&amp;fit=crop&amp;w=800&amp;q=85" alt="Table dressée avec un repas" loading="lazy" /><div class="eat-body"><h3>Dar Zaki</h3><p>Une adresse accueillante pour découvrir les grands classiques de la cuisine marocaine.</p></div></article>
          <article class="eat-card"><img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&amp;fit=crop&amp;w=800&amp;q=85" alt="Intérieur chaleureux d'un restaurant" loading="lazy" /><div class="eat-body"><h3>Le Dhow</h3><p>Une expérience singulière à bord d'un bateau, avec une jolie vue sur le Bouregreg.</p></div></article>
          <article class="eat-card"><img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&amp;fit=crop&amp;w=800&amp;q=85" alt="Salle de restaurant conviviale" loading="lazy" /><div class="eat-body"><h3>Café Maure</h3><p>Thé à la menthe et pâtisseries avec vue sur le fleuve, au cœur des Oudayas.</p></div></article>
        </div>
      </div>
    </section>
  
    <section id="reserver" class="section container booking-section">
      <div class="booking-panel">
        <p class="booking-kicker">Plan your stay</p>
        <h2>Choose what to book in Rabat</h2>
        <p class="booking-intro">Choose a category to see available places, then select the one you want to reserve.</p>
        <form class="booking-choice-form" action="services.php" method="get">
          <input type="hidden" name="city_id" value="<?= (int)$cityId ?>">
          <div class="booking-options">
            <label class="booking-option"><input type="radio" name="type" value="restaurant" required><span><strong>Restaurants</strong><small>Browse restaurants and local food</small></span></label>
            <label class="booking-option"><input type="radio" name="type" value="hotel" required><span><strong>Hotels</strong><small>Find a hotel in Rabat</small></span></label>
            <label class="booking-option"><input type="radio" name="type" value="both" required><span><strong>Both</strong><small>Browse restaurants and hotels</small></span></label>
          </div>
          <button class="booking-submit" type="submit">Show available places</button>
        </form>
      </div>
    </section>

  </main>
  <footer class="site-footer"><div class="container footer-inner"><p>© <span id="year"></span> Escales de Rabat — La capitale côté océan</p><a class="small" href="mailto:bonjour@escalesderabat.ma">bonjour@escalesderabat.ma</a></div></footer>
  <script>
    document.getElementById('year').textContent = new Date().getFullYear();
    const toggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');
    toggle.addEventListener('click', () => {
      const open = navLinks.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
    });
    navLinks.addEventListener('click', event => {
      if (event.target.closest('a')) {
        navLinks.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Ouvrir le menu');
      }
    });
  </script>
</body>
</html>
