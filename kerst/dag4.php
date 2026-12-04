<?php

// Bestand met de input
$bestand = "input3.txt";


 // Zoekt de kleinste patroonlengte

function berekenMinInstructies(string $barcode): int {
    $n = strlen($barcode);

    // Probeer elke lengte
    for ($lengte = 1; $lengte <= $n; $lengte++) {
        $geldig = true;

        // Loop door elke positie van het patroon
        for ($start = 0; $start < $lengte; $start++) {
            $bekendeKleur = null;

            // Kijk naar alle tekens die bij deze positie horen
            for ($i = $start; $i < $n; $i += $lengte) {
                $teken = $barcode[$i];

                // ? maakt niet uit
                if ($teken === '?') {
                    continue;
                }

                // Eerste kleur onthouden
                if ($bekendeKleur === null) {
                    $bekendeKleur = $teken;
                }
                // Andere kleur gevonden = fout
                elseif ($bekendeKleur !== $teken) {
                    $geldig = false;
                    break 2;
                }
            }
        }

        // Eerste geldige lengte teruggeven
        if ($geldig) {
            return $lengte;
        }
    }

    // Anders hele lengte gebruiken
    return $n;
}

// Bestaat het bestand?
if (file_exists($bestand)) {

    // Lees alle regels
    $regels = file($bestand, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    // Haal spaties weg
    $barcodes = array_map('trim', $regels);

    $antwoord1 = 0;

    // Tel alle antwoorden op
    foreach ($barcodes as $barcode) {
        if ($barcode !== '') {
            $antwoord1 += berekenMinInstructies($barcode);
        }
    }

} else {

    // Fout als bestand niet bestaat
    $antwoord1 = "Bestand niet gevonden!";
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