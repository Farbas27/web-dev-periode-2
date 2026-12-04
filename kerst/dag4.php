<?php

$bestand = "input4.txt";

$barcodes = file_exists($bestand)
    ? array_map('trim', file($bestand, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES))
    : [];

$antwoord1 = 0;

// Hier gaan we later alle barcodes verwerken
foreach ($barcodes as $barcode) {

    $lengte = strlen($barcode);

    

    // Tijdelijke test
    $antwoord1 += $lengte;
}

?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Dag 4 - Perilous Pier</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>🎄 Dag 4 🎄</h1>

<div class="kaart">

    <h2>Part 1</h2>
    <p class="resultaat"><?php echo $antwoord1; ?></p>

    <a href="index.html">Terug</a>

</div>

<audio autoplay loop controls>
    <source src="purrple-cat-ice-palace-06-the-toymaker.mp3" type="audio/mpeg">
</audio>

</body>
</html>