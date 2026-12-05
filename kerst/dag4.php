<?php

$bestand = "input3.txt";

// Zoekt de kleinste patroonlengte die bij de barcode past
function zoekPatroonLengte(string $barcode): int
{
    $n = strlen($barcode);

    // Test alle mogelijke patroonlengtes
    for ($lengte = 1; $lengte <= $n; $lengte++) {

        $geldig = true;

        // Controleer elke positie van het patroon
        for ($start = 0; $start < $lengte; $start++) {

            $kleur = null;

            // Kijk naar alle tekens die bij dezelfde plek in het patroon horen
            for ($i = $start; $i < $n; $i += $lengte) {

                $teken = $barcode[$i];

                // ? mag elke kleur voorstellen
                if ($teken === '?') {
                    continue;
                }

                // Bewaar de eerste gevonden kleur
                if ($kleur === null) {
                    $kleur = $teken;
                }

                // Verschillende kleuren gevonden, dus geen geldig patroon
                elseif ($kleur !== $teken) {
                    $geldig = false;
                    break;
                }
            }

            // Stop als het patroon al ongeldig is
            if (!$geldig) {
                break;
            }
        }

        // Eerste geldige patroon gevonden
        if ($geldig) {
            return $lengte;
        }
    }

    // Als niets werkt, is de hele barcode het patroon
    return $n;
}

if (file_exists($bestand)) {

    // Lees alle regels uit het bestand
    $regels = file($bestand, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    // Verwijder eventuele spaties
    $barcodes = array_map('trim', $regels);

    // PART 1: Bereken de som van alle barcode-patronen
    $antwoord1 = 0;

    foreach ($barcodes as $barcode) {
        $antwoord1 += zoekPatroonLengte($barcode);
    }

    // PART 2: Maak één grote barcode van alle regels samen
    $groteBarcode = implode('', $barcodes);

    $antwoord2 = zoekPatroonLengte($groteBarcode);

} else {

    $antwoord1 = "Bestand niet gevonden!";
    $antwoord2 = "-";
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

    <h2>Part 2</h2>
    <p class="resultaat"><?php echo $antwoord2; ?></p>

    <a href="index.html">Terug</a>

</div>

<audio autoplay loop controls>
    <source src="purrple-cat-ice-palace-06-the-toymaker.mp3" type="audio/mpeg">
</audio>

</body>
</html>
