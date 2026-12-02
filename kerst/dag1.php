<?php

$input = file("input.txt", FILE_IGNORE_NEW_LINES);

$teller = [];

foreach ($input as $id) {
    if (isset($teller[$id])) {
        $teller[$id]++;
    } else {
        $teller[$id] = 1;
    }
}

/* Part 1 - 3 meest voorkomende */
$meeste = $teller;
arsort($meeste);

$top3 = array_slice(array_keys($meeste), 0, 3);
$antwoord1 = $top3[0] * $top3[1] * $top3[2];

/* Part 2 - 3 minst voorkomende */
$minste = $teller;
asort($minste);

$bottom3 = array_slice(array_keys($minste), 0, 3);
$antwoord2 = $bottom3[0] * $bottom3[1] * $bottom3[2];

?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Dag 1</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>🎄 Dag 1</h1>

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