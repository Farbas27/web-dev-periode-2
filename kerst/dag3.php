<?php

// Bestandsnaam instellen en het rooster inlezen (lege regels overslaan en spaties/enters trimmen)
$bestand = "input2.txt";
$grid = file_exists($bestand) 
    ? array_map('trim', file($bestand, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)) 
    : [];

// Bepaal het aantal rijen en kolommen van het rooster
$rows = count($grid);
$cols = $rows > 0 ? strlen($grid[0]) : 0;

// Variabelen om de antwoorden in op te slaan
$antwoord1 = 0;
$antwoord2 = 0;


// PART 1: Alleen rechte vierkanten tellen


// Loop door elk vakje in het rooster als mogelijk linkerbovenhoek (r1, c1)
for ($r1 = 0; $r1 < $rows; $r1++) {
    for ($c1 = 0; $c1 < $cols; $c1++) {
        
        // Sla vakjes over die geen '#' bevatten
        if ($grid[$r1][$c1] !== '#') {
            continue;
        }

        // Probeer elke mogelijke zijdelengte ($size) zolang we binnen het rooster blijven
        for ($size = 1; $r1 + $size < $rows && $c1 + $size < $cols; $size++) {
            
            // Controleer of de andere drie hoeken (rechtsboven, linksonder, rechtsonder) ook een '#' zijn
            if (
                $grid[$r1][$c1 + $size] === '#' &&
                $grid[$r1 + $size][$c1] === '#' &&
                $grid[$r1 + $size][$c1 + $size] === '#'
            ) {
                $antwoord1++;
            }
        }
    }
}


// PART 2: Rechte én schuin gedraaide vierkanten tellen

// Kies een eerste hoekpunt (r1, c1)
for ($r1 = 0; $r1 < $rows; $r1++) {
    for ($c1 = 0; $c1 < $cols; $c1++) {
        
        // Alleen starten vanaf een geldig '#' teken
        if ($grid[$r1][$c1] !== '#') {
            continue;
        }

        // Kies een tweede hoekpunt (r2, c2) rechts (dc > 0) en op dezelfde hoogte of lager (dr >= 0).
        // Deze richting zorgt ervoor dat elk vierkant maar vanuit 1 startpunt wordt gevonden (geen dubbeltellingen).
        for ($dr = 0; $r1 + $dr < $rows; $dr++) {
            for ($dc = 1; $c1 + $dc < $cols; $dc++) {
                $r2 = $r1 + $dr;
                $c2 = $c1 + $dc;

                // Het tweede hoekpunt moet ook een '#' zijn
                if ($grid[$r2][$c2] !== '#') {
                    continue;
                }

                // Bereken de overige twee hoekpunten door de vector (dr, dc) 90 graden met de klok mee te draaien
                $r3 = $r2 + $dc; // Hoekpunt 3 (rechtsonder)
                $c3 = $c2 - $dr;

                $r4 = $r1 + $dc; // Hoekpunt 4 (linksonder)
                $c4 = $c1 - $dr;

                // Controleer of beide berekende hoekpunten binnen de grenzen van het rooster vallen
                // én of op beide plekken een '#' staat
                if (
                    $r3 >= 0 && $r3 < $rows && $c3 >= 0 && $c3 < $cols &&
                    $r4 >= 0 && $r4 < $rows && $c4 >= 0 && $c4 < $cols &&
                    $grid[$r3][$c3] === '#' &&
                    $grid[$r4][$c4] === '#'
                ) {
                    $antwoord2++;
                }
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Dag 3 - Foggy Forest</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>🎄 Dag 3 🎄</h1>

<!-- Resultatenkaart -->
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
