<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AVTRANS Concept | Transport International à Saint-Brieuc et au-delà</title>
  <meta name="description" content="AVTRANS Concept propose des solutions de transport international et de fret sur Saint-Brieuc et dans le monde. Transport sous température contrôlée, suivi en temps réel.">
  <meta name="keywords" content="transport Saint-Brieuc, transport international Saint-Brieuc, AVTRANS Concept, fret Saint-Brieuc, transport température dirigée, suivi livraison temps réel Saint-Brieuc">
  <link rel="stylesheet" href="styles.css">
  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
  <link href="https://fonts.googleapis.com/css?family=Roboto:400,500,700&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  <link rel="icon" type="image/png" href="img/favicon.png">
</head>
<body>

  <?php include 'navbar.php'; ?>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h1>Le transport au service de votre entreprise, partout dans le monde</h1>
      <p>Des solutions logistiques sur mesure pour toutes vos opérations de fret, que vous soyez à Saint-Brieuc ou à l'international.</p>
    </div>
  </section>

  <!-- Services Section -->
  <section class="services-section">
    <h1>Nos Services</h1>
    <div class="service-boxes">
      <div class="service-box">
        <img src="img/service-vehicule.png" alt="Véhicules adaptés">
        <h3>Transport Fret International</h3>
        <p>Nous assurons vos livraisons internationales, y compris vers Saint-Brieuc, avec des solutions rapides et efficaces.</p>
      </div>
      <div class="service-box">
        <img src="img/service-temperature.png" alt="Transport sous température dirigée">
        <h3>Transport sous température contrôlée</h3>
        <p>Garantissez l’intégrité de vos marchandises sensibles à Saint-Brieuc et partout ailleurs grâce à notre expertise en température dirigée.</p>
      </div>
      <div class="service-box">
        <img src="img/service-tracabilite.png" alt="Traçabilité et suivi">
        <h3>Suivi de livraison en temps réel</h3>
        <p>Grâce à la géolocalisation en direct, vous êtes informé à chaque étape du processus, que ce soit pour des livraisons locales à Saint-Brieuc ou à l'international.</p>
      </div>
    </div>
    <a href="services.php" class="cta">Découvrez nos services</a>
  </section>

  <section class="map-section">
    <h2>Nous trouver à Saint-Brieuc et dans toute la Bretagne</h2>
    <p>Situé à Pommeret, proche de Saint-Brieuc, AVTRANS Concept dessert toute la région avec des solutions de transport adaptées à vos besoins logistiques.</p>
    <div id="map"></div>
  </section>

  <?php include 'footer.php'; ?>

  <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
  <script>
    var map = L.map('map').setView([48.477478855206, -2.62080659942377], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    L.marker([48.477478855206, -2.62080659942377]).addTo(map)
      .bindPopup('<b>AVTRANS Concept</b><br>22120 Pommeret, près de Saint-Brieuc, France.')
      .openPopup();
  </script>
</body>
</html>
