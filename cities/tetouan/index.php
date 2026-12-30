<?php
if (!isset($city['id'])) { header('Location: ../../index.php'); exit; }
$cityId = (int)$city['id'];
?>
﻿<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="description" content="Découvrez Tétouan : médina classée, héritage andalou, places historiques et saveurs du nord marocain." />
  <title>Escales de Tétouan - La Colombe blanche</title>
  <link rel="stylesheet" href="cities/tetouan/index.css" />
</head>
<body>
  <header class="site-header">
    <nav class="nav container" aria-label="Navigation principale">
      <div class="brand">
        <a href="index.php" class="logo">Escales de Tétouan</a>
        <p class="tagline">La Colombe blanche — visites douces & sur mesure</p>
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
        <p class="eyebrow">Entre héritage andalou et montagnes du Rif</p>
        <h1>Explorez Tétouan à votre rythme</h1>
        <p class="lead">Une ville blanche au pied du Rif, où ruelles andalouses, artisanat et culture du nord marocain vous invitent à prendre le temps.</p>
        <a class="btn primary" href="#decouvrir">Commencer l'aventure <span aria-hidden="true">→</span></a>
      </div>
    </section>
  </header>

  <main>
    <section id="decouvrir" class="section container">
      <p class="eyebrow">Nos incontournables</p><h2>Découvrir Tétouan</h2>
      <p class="section-sub">Une médina vivante, des places lumineuses et des traces d'histoire à chaque détour.</p>
      <div class="grid cards">
        <article class="card"><img src="https://images.unsplash.com/photo-1539020140153-e479b8c22e70?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Ruelle étroite dans une ancienne médina marocaine" loading="lazy" /><div class="card-body"><h3>Médina de Tétouan</h3><p class="short">Un dédale vivant de ruelles, d'ateliers et de maisons blanchies, inscrit au patrimoine mondial.</p></div><div class="card-overlay"><p>Découvrez les traces andalouses, les souks et les petites places de la médina classée à l'UNESCO.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Medina+Tetouan">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://whc.unesco.org/en/list/837/">📘 UNESCO</a></div></div></article>
        <article class="card"><img src="https://images.unsplash.com/photo-1597212618440-806262de4f6b?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Architecture traditionnelle marocaine" loading="lazy" /><div class="card-body"><h3>Place Hassan II</h3><p class="short">La grande place du centre historique, face à la porte monumentale du Palais royal.</p></div><div class="card-overlay"><p>Observez les façades, la porte royale et l'animation de cette place emblématique.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Place+Hassan+II+Tetouan">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://www.visitmorocco.com/en/travel/tetouan">📘 Guide officiel</a></div></div></article>
        <article class="card"><img src="https://images.unsplash.com/photo-1548013146-72479768bada?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Façade historique aux détails décoratifs" loading="lazy" /><div class="card-body"><h3>Quartier de l'Ensanche</h3><p class="short">Avenues et bâtiments hispano-mauresques racontent une autre époque de la ville.</p></div><div class="card-overlay"><p>Promenez-vous autour de l'avenue Mohammed V et de la place Moulay El Mehdi.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Place+Moulay+El+Mehdi+Tetouan">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/search?q=Ensanche+Tetouan">📘 Plus d'infos</a></div></div></article>
        <article class="card"><img src="https://images.unsplash.com/photo-1562835155-7c3c7a6c51e0?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Détails d'un monument historique marocain" loading="lazy" /><div class="card-body"><h3>Kasbah & musée ethnographique</h3><p class="short">Objets, costumes et savoir-faire donnent un aperçu des traditions du nord.</p></div><div class="card-overlay"><p>Explorez les collections consacrées à l'art et aux traditions de la région.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Musee+Ethnographique+Tetouan">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/search?q=Musee+ethnographique+Tetouan">📘 Plus d'infos</a></div></div></article>
        <article class="card"><img src="https://images.unsplash.com/photo-1470252649378-9c29740c9fa8?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Jardin et paysage en lumière douce" loading="lazy" /><div class="card-body"><h3>Musée archéologique</h3><p class="short">Une collection qui fait voyager à travers les découvertes anciennes du nord marocain.</p></div><div class="card-overlay"><p>Faites une pause culturelle pour mieux comprendre l'histoire de la région.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Musee+Archeologique+Tetouan">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/search?q=Musee+archeologique+Tetouan">📘 Plus d'infos</a></div></div></article>
        <article class="card"><img src="https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&amp;fit=crop&amp;w=900&amp;q=85" alt="Paysage de la côte méditerranéenne" loading="lazy" /><div class="card-body"><h3>Site antique de Tamuda</h3><p class="short">Les vestiges d'une ancienne cité à quelques kilomètres de Tétouan.</p></div><div class="card-overlay"><p>Prolongez votre découverte avec une sortie vers le site archéologique de Tamuda.</p><div class="links"><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&amp;query=Tamuda+Tetouan">📍 Localisation</a><a class="btn outline" target="_blank" rel="noopener" href="https://www.google.com/search?q=Tamuda+site+archeologique">📘 Plus d'infos</a></div></div></article>
      </div>
    </section>
    <section id="manger" class="section pale">
      <div class="container">
        <p class="eyebrow">À table</p><h2>Saveurs de Tétouan</h2>
        <p class="section-sub">Cuisine du nord, influences andalouses et produits de la Méditerranée.</p>
        <div class="grid three-cards">
          <article class="eat-card"><img src="https://images.unsplash.com/photo-1541518763669-27fef04b14ea?auto=format&amp;fit=crop&amp;w=800&amp;q=85" alt="Repas traditionnel servi à table" loading="lazy" /><div class="eat-body"><h3>Dar La Medina Tetawen</h3><p>Une maison culturelle et une table pour goûter à la cuisine traditionnelle tétouanaise.</p></div></article>
          <article class="eat-card"><img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&amp;fit=crop&amp;w=800&amp;q=85" alt="Table conviviale dans un restaurant" loading="lazy" /><div class="eat-body"><h3>Saveurs de la médina</h3><p>Tajines, salades et recettes familiales à savourer dans une adresse locale.</p></div></article>
          <article class="eat-card"><img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&amp;fit=crop&amp;w=800&amp;q=85" alt="Salle de restaurant chaleureuse" loading="lazy" /><div class="eat-body"><h3>Poissons & cuisine du nord</h3><p>Découvrez les produits de la côte et les spécialités qui mêlent influences marocaines et méditerranéennes.</p></div></article>
        </div>
      </div>
    </section>
  
    <section id="reserver" class="section container booking-section">
      <div class="booking-panel">
        <p class="booking-kicker">Plan your stay</p>
        <h2>Choose what to book in Tetouan</h2>
        <p class="booking-intro">Choose a category to see available places, then select the one you want to reserve.</p>
        <form class="booking-choice-form" action="services.php" method="get">
          <input type="hidden" name="city_id" value="<?= (int)$cityId ?>">
          <div class="booking-options">
            <label class="booking-option"><input type="radio" name="type" value="restaurant" required><span><strong>Restaurants</strong><small>Browse restaurants and local food</small></span></label>
            <label class="booking-option"><input type="radio" name="type" value="hotel" required><span><strong>Hotels</strong><small>Find a hotel in Tetouan</small></span></label>
            <label class="booking-option"><input type="radio" name="type" value="both" required><span><strong>Both</strong><small>Browse restaurants and hotels</small></span></label>
          </div>
          <button class="booking-submit" type="submit">Show available places</button>
        </form>
      </div>
    </section>

  </main>
  <footer class="site-footer"><div class="container footer-inner"><p>© <span id="year"></span> Escales de Tétouan - La Colombe blanche</p><a class="small" href="mailto:bonjour@escalesdetetouan.ma">bonjour@escalesdetetouan.ma</a></div></footer>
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



