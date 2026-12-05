<?php

// alle knoppen direct in een overzichtelijke lijst
$knoppen = ["/3", "*9", "1->9", "*6", "bksp", "oct", "3", "0->9", "6"];

// Deze functie berekent het nieuwe getal nadat je 1 keer op een knop drukt
function drukOpKnop($waarde, $knop)
{
    // 1. Knop [oct]: zet het getal om naar het 8-tallig stelsel (octaal)
    if ($knop == "oct") {
        return (int) decoct($waarde);
    }

    // 2. Knop [bksp]: haalt het laatste cijfer aan de rechterkant weg
    if ($knop == "bksp") {
        return (int) floor($waarde / 10);
    }

    // 3. Knop [*A]: als de knop begint met een *, gaan we vermenigvuldigen
    if ($knop[0] == "*") {
        $getal = (int) substr($knop, 1);
        return $waarde * $getal;
    }

    // 4. Knop [/A]: als de knop begint met een /, gaan we delen
    if ($knop[0] == "/") {
        $getal = (int) substr($knop, 1);
        return (int) floor($waarde / $getal);
    }

    // 5. Knop [A->B]: als er een pijltje (->) in de knop staat, vervangen we cijfers
    if (strpos($knop, "->") !== false) {
        $delen = explode("->", $knop);
        $oud = $delen[0];
        $nieuw = $delen[1];

        $tekst = str_replace($oud, $nieuw, (string) $waarde);
        return (int) $tekst;
    }

    // 6. Knop [A]: geen speciaal teken, dus gewoon een cijferknop
    if ($waarde == 0) {
        return (int) $knop;
    } else {
        return (int) ($waarde . $knop);
    }
}


// PART 1: Alle mogelijke getallen zoeken binnen maximaal 3 keer drukken

// Maak een lijst voor alle getallen die we vinden 
$gevondenGetallen = [];

// LOOP 1: 1e keer drukken 
foreach ($knoppen as $knop1) {
    $getal1 = drukOpKnop(0, $knop1);
    $gevondenGetallen[] = $getal1;

    // LOOP 2: 2e keer drukken 
    foreach ($knoppen as $knop2) {
        $getal2 = drukOpKnop($getal1, $knop2);
        $gevondenGetallen[] = $getal2;

        // LOOP 3: 3e keer drukken
        foreach ($knoppen as $knop3) {
            $getal3 = drukOpKnop($getal2, $knop3);
            $gevondenGetallen[] = $getal3;
        }
    }
}

// Haal dubbele getallen weg en tel alles bij elkaar op
$uniekeGetallen = array_unique($gevondenGetallen);
$antwoord1 = array_sum($uniekeGetallen);


// PART 2: Onbeperkt drukken, maar maximaal 4 cijfers op het scherm 

// Wachtrij met getallen die we nog moeten uitproberen 
$teOnderzoeken = [0];
$index = 0;

// Lijst om bij te houden welke getallen we al hebben gezien 
// We gebruiken het getal als sleutel zodat PHP supersnel kan checken of hij al bestaat
$bezocht = [0 => true];

// Ga door zolang er nog getallen in onze wachtrij staan
while ($index < count($teOnderzoeken)) {

    // Pak het volgende getal uit de wachtrij
    $huidigGetal = $teOnderzoeken[$index];
    $index++;

    // Probeer elke knop op dit getal uit
    foreach ($knoppen as $knop) {
        $nieuwGetal = drukOpKnop($huidigGetal, $knop);

        // Veiligheidsregel van de magnetron: maximaal 4 cijfers
        if ($nieuwGetal > 9999) {
            continue;
        }

        // Hebben we dit nieuwe getal nog NIET eerder gevonden?
        if (!isset($bezocht[$nieuwGetal])) {
            // Markeer als gevonden
            $bezocht[$nieuwGetal] = true;

            // Zet het in de wachtrij om straks weer verder op te drukken
            $teOnderzoeken[] = $nieuwGetal;
        }
    }
}

// Alle gevonden getallen staan nu als sleutel in $bezocht.
// Met array_keys() pakken we al die getallen en met array_sum() tellen we ze op.
$antwoord2 = array_sum(array_keys($bezocht));

?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Dag 5 - Rhythmic Factory</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>🎄 Dag 5 🎄</h1>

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
