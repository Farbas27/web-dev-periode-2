<?php

$bestand = "input4.txt";

$barcodes = file_exists($bestand)
    ? array_map('trim', file($bestand, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES))
    : [];

// Hier komt het eindantwoord voor part 1
$antwoord1 = 0;

// Verwerk elke barcode afzonderlijk
foreach ($barcodes as $barcode) {

    // Lengte van de huidige barcode
    $n = strlen($barcode);

    // Test elke mogelijke patroonlengte
    for ($lengte = 1; $lengte <= $n; $lengte++) {

        $geldig = true;
        $patroon = [];

        // Controleer of deze patroonlengte geldig is
        for ($i = 0; $i < $n; $i++) {

            $teken = $barcode[$i];

            // Bepaal welke positie in het patroon hierbij hoort
            $positie = $i % $lengte;

            // ? mag elke kleur voorstellen
            if ($teken === '?') {
                continue;
            }

            // Controleer of dezelfde patroonpositie dezelfde kleur houdt
            if (isset($patroon[$positie])) {

                if ($patroon[$positie] !== $teken) {
                    $geldig = false;
                    break;
                }

            } else {

                // Eerste keer dat deze positie voorkomt
                $patroon[$positie] = $teken;
            }
        }

        // Eerste geldige patroon gevonden
        if ($geldig) {
            $antwoord1 += $lengte;
            break;
        }
    }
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