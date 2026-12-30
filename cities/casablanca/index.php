<?php
if (!isset($city['id'])) { header('Location: ../../index.php'); exit; }
$cityId = (int)$city['id'];
?>
﻿<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="description" content="Découvrez Casablanca : la mosquée Hassan II, les quartiers Art déco, la corniche et les meilleures adresses de la métropole marocaine." />
  <title>Escales de Casablanca - La ville atlantique</title>
  <link rel="stylesheet" href="cities/casablanca/index.css" />
</head>
<body>
  <header class="site-header">
    <nav class="nav container" aria-label="Navigation principale">
      <div class="brand">
        <a href="index.php" class="logo">Escales de Casablanca</a>
        <p class="tagline">La ville atlantique — visites douces & sur mesure</p>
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
        <h1>Explorez Casablanca à votre rythme</h1>
        <p class="lead">Une métropole vibrante entre océan et grands boulevards, où patrimoine Art déco et vie contemporaine se rencontrent. Nous imaginons des visites adaptées à vos envies.</p>
        <a class="btn primary" href="#decouvrir">Commencer l'aventure <span aria-hidden="true">→</span></a>
      </div>
    </section>
  </header>

  <main>
    <section id="decouvrir" class="section container">
      <p class="eyebrow">Nos incontournables</p><h2>Découvrir Casablanca</h2>
      <p class="section-sub">Architecture, océan et culture : explorez les visages contrastés de la capitale économique du Maroc.</p>
      <div class="grid cards">
        <article class="card"><img src="https://images.unsplash.com/photo-1562835155-7c3c7a6c51e0?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Mosquée monumentale au bord de l'océan" loading="lazy" /><div class="card-body"><h3>Mosquée Hassan II</h3><p class="short">Un monument spectaculaire posé au-dessus de l'Atlantique, emblème de Casablanca.</p></div><div class="card-overlay"><p>Admirez son architecture et son emplacement unique au bord de l'océan.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Mosquee+Hassan+II+Casablanca">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://fr.wikipedia.org/wiki/Mosqu%C3%A9e_Hassan-II">📘 Plus d'infos</a></div></div></article>
        <article class="card"><img src="https://images.unsplash.com/photo-1597212618440-806262de4f6b?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Détails d'architecture marocaine traditionnelle" loading="lazy" /><div class="card-body"><h3>Quartier des Habous</h3><p class="short">Arcades, librairies et échoppes dans un quartier plein de charme et de savoir-faire.</p></div><div class="card-overlay"><p>Promenez-vous dans les ruelles des Habous et découvrez l'artisanat et les douceurs locales.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Quartier+Habous+Casablanca">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/search?q=Quartier+Habous+Casablanca">📘 Plus d'infos</a></div></div></article>
        <article class="card"><img src="https://images.unsplash.com/photo-1548013146-72479768bada?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Façade historique aux motifs décoratifs" loading="lazy" /><div class="card-body"><h3>Centre Art déco</h3><p class="short">Façades élégantes, balcons ouvragés et héritage architectural du centre-ville.</p></div><div class="card-overlay"><p>Levez les yeux et repérez les détails Art déco qui racontent l'histoire moderne de la ville.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Architecture+Art+Deco+Casablanca">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/search?q=Art+deco+Casablanca">📘 Plus d'infos</a></div></div></article>
        <article class="card"><img src="https://images.unsplash.com/photo-1539020140153-e479b8c22e70?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Ruelle animée dans une ville marocaine" loading="lazy" /><div class="card-body"><h3>Ancienne médina</h3><p class="short">Une parenthèse vivante entre remparts, marchés de quartier et petites échoppes.</p></div><div class="card-overlay"><p>Partez à la découverte des ruelles et de la vie quotidienne de la médina.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Ancienne+Medina+Casablanca">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/search?q=Ancienne+medina+Casablanca">📘 Plus d'infos</a></div></div></article>
        <article class="card"><img src="https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Vagues de l'océan Atlantique" loading="lazy" /><div class="card-body"><h3>La Corniche</h3><p class="short">Promenade en bord d'océan, terrasses animées et couchers de soleil sur l'Atlantique.</p></div><div class="card-overlay"><p>Profitez de l'air marin et des promenades qui longent la côte casablancaise.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Corniche+Ain+Diab+Casablanca">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/search?q=Corniche+Ain+Diab+Casablanca">🌊 En savoir plus</a></div></div></article>
        <article class="card"><img src="https://images.unsplash.com/photo-1470252649378-9c29740c9fa8?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Jardin verdoyant sous la lumière du matin" loading="lazy" /><div class="card-body"><h3>Parc de la Ligue Arabe</h3><p class="short">Allées ombragées et palmiers au cœur de la ville, pour une pause au vert.</p></div><div class="card-overlay"><p>Un grand jardin urbain pour souffler entre deux découvertes du centre-ville.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Parc+Ligue+Arabe+Casablanca">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/search?q=Parc+de+la+Ligue+Arabe+Casablanca">📘 Plus d'infos</a></div></div></article>
      </div>
    </section>
    <section id="manger" class="section pale">
      <div class="container">
        <p class="eyebrow">À table</p><h2>Manger à Casablanca</h2>
        <p class="section-sub">Quelques idées pour savourer la cuisine marocaine et les belles tables de la ville.</p>
        <div class="grid three-cards">
          <article class="eat-card"><img src="https://images.unsplash.com/photo-1541518763669-27fef04b14ea?auto=format&amp;fit=crop&amp;w=800&amp;q=85" alt="Table dressée avec un repas" loading="lazy" /><div class="eat-body"><h3>La Sqala</h3><p>Une adresse accueillante pour découvrir les grands classiques de la cuisine marocaine.</p></div></article>
          <article class="eat-card"><img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&amp;fit=crop&amp;w=800&amp;q=85" alt="Intérieur chaleureux d'un restaurant" loading="lazy" /><div class="eat-body"><h3>Rick Cafe</h3><p>Une expérience singulière dans une élégante demeure près de la médina.</p></div></article>
          <article class="eat-card"><img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&amp;fit=crop&amp;w=800&amp;q=85" alt="Salle de restaurant conviviale" loading="lazy" /><div class="eat-body"><h3>Bennis Habous</h3><p>Thé à la menthe et pâtisseries dans le quartier des Habous.</p></div></article>
        </div>
      </div>
    </section>
  
    <section id="reserver" class="section container booking-section">
      <div class="booking-panel">
        <p class="booking-kicker">Plan your stay</p>
        <h2>Choose what to book in Casablanca</h2>
        <p class="booking-intro">Choose a category to see available places, then select the one you want to reserve.</p>
        <form class="booking-choice-form" action="services.php" method="get">
          <input type="hidden" name="city_id" value="<?= (int)$cityId ?>">
          <div class="booking-options">
            <label class="booking-option"><input type="radio" name="type" value="restaurant" required><span><strong>Restaurants</strong><small>Browse restaurants and local food</small></span></label>
            <label class="booking-option"><input type="radio" name="type" value="hotel" required><span><strong>Hotels</strong><small>Find a hotel in Casablanca</small></span></label>
            <label class="booking-option"><input type="radio" name="type" value="both" required><span><strong>Both</strong><small>Browse restaurants and hotels</small></span></label>
          </div>
          <button class="booking-submit" type="submit">Show available places</button>
        </form>
      </div>
    </section>

  </main>
  <footer class="site-footer"><div class="container footer-inner"><p>© <span id="year"></span> Escales de Casablanca - La ville atlantique</p><a class="small" href="mailto:bonjour@escalesdecasablanca.ma">bonjour@escalesdecasablanca.ma</a></div></footer>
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


