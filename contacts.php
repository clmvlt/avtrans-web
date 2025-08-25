<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contacts | AVTRANS Concept</title>
  <link rel="icon" type="image/png" href="img/favicon.png"> <!-- Favicon -->
  <link rel="stylesheet" href="styles.css">
  <link href="https://fonts.googleapis.com/css?family=Roboto:400,500,700&display=swap" rel="stylesheet">
  <!-- Leaflet CSS for the map -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
</head>
<body>

  <!-- Navbar (importée) -->
  <?php include 'navbar.php'; ?>

  <!-- Main Section - Contact -->
  <section class="contact-section">
    <h1>Contactez-nous</h1>
    <p>Vous souhaitez en savoir plus sur nos services ou obtenir un devis ? Contactez-nous via le formulaire ci-dessous ou par téléphone. Nous nous engageons à vous répondre dans les plus brefs délais.</p>

    <div class="contact-info">
      <div class="contact-details">
        <h2>Coordonnées</h2>
        <p><strong>AVTRANS Concept</strong></p>
        <p>Rue Fulgence Bienvenue, 22120 Pommeret, France</p>
        <p>Tel: +33 (0) 2 57 77 07 77</p>
        <p>Mobile: +33 (0) 6 66 58 13 21</p>
      </div>

      <!-- Contact Form -->
      <div class="contact-form">
        <h2>Formulaire de contact</h2>
        <form id="contactForm" method="post" action="submit_contact.php">
          <label for="name">Nom</label>
          <input type="text" id="name" name="name" required>

          <label for="email">Email</label>
          <input type="email" id="email" name="email" required>

          <label for="message">Message</label>
          <textarea id="message" name="message" rows="5" required></textarea>

          <div>
              <label for="terms">J’accepte les termes et conditions</label>
              <input type="checkbox" id="terms" name="terms" required>
            </div>

          <button type="submit">Envoyer</button>
        </form>
      </div>
    </div>
  </section>

  <!-- Map Section -->
  <section class="map-section">
    <h2>Nous localiser</h2>
    <div id="map"></div>
  </section>

  <!-- Footer -->
  <?php include 'footer.php'; ?>
  

  <!-- Leaflet JS for the map -->
  <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
  <script>
    var map = L.map('map').setView([48.477478855206, -2.62080659942377], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    L.marker([48.477478855206, -2.62080659942377]).addTo(map)
      .bindPopup('<b>AVTRANS Concept</b><br>22120 Pommeret, France.')
      .openPopup();
  </script>

</body>
</html>
