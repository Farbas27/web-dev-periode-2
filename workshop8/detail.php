<?php
// Maak verbinding met de database via het externe bestand
include "includes/db.php";

// Haal het product-ID uit de URL of zet op null als het ontbreekt
$id = $_GET['id'] ?? null;

// Stuur de bezoeker terug naar de homepagina als er geen geldig ID in de URL staat
if (!$id) {
    header("Location: index.php");
    exit;
}

// Bereid een veilige SQL query voor om SQL-injectie te voorkomen
$stmt = $pdo->prepare("SELECT * FROM producten WHERE id = ?");
$stmt->execute([$id]);

// Haal de gegevens van het gekozen product op uit de database
$product = $stmt->fetch();

// Stop het script en toon een foutmelding als het product niet bestaat
if (!$product) {
    die("Robot niet gevonden. <a href='index.php'>Terug naar overzicht</a>");
}
?>

<!doctype html>
<html lang="nl">
  <head>
    <!-- Basisinstellingen voor tekenset en mobiele weergave -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    <!-- Dynamische paginatitel op basis van de productnaam -->
    <title><?php echo htmlspecialchars($product['naam']); ?> - Robot Shop</title>
    
    <!-- Koppel de externe stylesheet -->
    <link rel="stylesheet" href="css/style.css" />
  </head>
  <body>

    <!-- Header met hoofdtitel en navigatiemenu -->
    <div id="header">
      <h1>🤖 Robot Shop</h1>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="bestellen.php?id=<?php echo $product['id']; ?>">Bestellen</a></li>
        <li><a href="#footer">Contact</a></li>
      </ul>
    </div>

    <!-- Hoofdcontainer voor de productdetails -->
    <div class="detail-container">

      <!-- Fotogalerij -->
      <div class="gallery">

        <!-- Grote hoofdafbeelding die verandert wanneer je op een thumbnail klikt -->
        <img
          id="groot"
          src="foto/<?php echo htmlspecialchars($product['afbeelding']); ?>"
          alt="<?php echo htmlspecialchars($product['naam']); ?>"
        >

        <!-- Container voor de kleine voorbeeldfoto's-->
        <div class="thumbs">

          <!-- Eerste foto: controleer of het veld gevuld is en het bestand in de map 'foto' staat -->
          <?php if (!empty($product['afbeelding']) && file_exists("foto/" . $product['afbeelding'])): ?>
            <img
              class="thumb actief"
              src="foto/<?php echo htmlspecialchars($product['afbeelding']); ?>"
              alt="Foto 1"
            >
          <?php endif; ?>

          <!-- Tweede foto: wordt alleen getoond als deze in de database en in de map staat -->
          <?php if (!empty($product['afbeelding2']) && file_exists("foto/" . $product['afbeelding2'])): ?>
            <img
              class="thumb"
              src="foto/<?php echo htmlspecialchars($product['afbeelding2']); ?>"
              alt="Foto 2"
            >
          <?php endif; ?>

          <!-- Derde foto: wordt alleen getoond als deze in de database én in de map staat -->
          <?php if (!empty($product['afbeelding3']) && file_exists("foto/" . $product['afbeelding3'])): ?>
            <img
              class="thumb"
              src="foto/<?php echo htmlspecialchars($product['afbeelding3']); ?>"
              alt="Foto 3"
            >
          <?php endif; ?>

        </div>
      </div>

      <!-- Informatieblok met productnaam, prijs, omschrijving en actieknoppen -->
      <div class="detail-info">
        <!-- Productnaam -->
        <h2><?php echo htmlspecialchars($product['naam']); ?></h2>
        
        <!-- Prijs geformatteerd volgens Nederlandse standaard -->
        <p class="prijs">Prijs: €<?php echo number_format($product['prijs'], 2, ',', '.'); ?></p>

        <!-- Productomschrijving met behoud van enters/regeleinden -->
        <p>
          <?php echo nl2br(htmlspecialchars($product['omschrijving'])); ?>
        </p>

        <!-- Knoppen om het product te bestellen of terug te keren naar het overzicht -->
        <div class="detail-acties">
          <a href="bestellen.php?id=<?php echo $product['id']; ?>" class="btn-bestellen">Bestellen</a>
          <a href="index.php" class="btn-terug">← Terug naar overzicht</a>
        </div>
      </div>
    </div>

    <!-- Footer onderaan de pagina -->
    <footer id="footer">
      <p>&copy; 2026 Robot Shop</p>
    </footer>

    <script>
      // Sla de URL van deze laatst bekeken productpagina op in de browser
      localStorage.setItem("laatsteProduct", window.location.href);

      // Selecteer de grote hoofdafbeelding
      const groot = document.getElementById("groot");
      
      // Selecteer alle kleine thumbnail afbeeldingen
      const thumbs = document.querySelectorAll(".thumb");

      // Loop door elke thumbnail en voeg een klik event toe
      thumbs.forEach(function(thumb) {
        thumb.addEventListener("click", function() {
          // Verander de bron (src) van de grote afbeelding naar die van de aangeklikte thumbnail
          groot.src = this.src;

          // Verwijder eerst de actief klasse van alle thumbnails
          thumbs.forEach(t => t.classList.remove("actief"));
          
          // Voeg de actief klasse toe aan de aangeklikte thumbnail voor de cyaankleurige rand
          this.classList.add("actief");
        });
      });
    </script>

  </body>
</html>
