<?php

$program = trim(file_get_contents("input1.txt"));

$kleuren = [
    'r' => 0,
    'o' => 1,
    'y' => 2,
    'g' => 3,
    'b' => 4,
    'v' => 5
];

// PART 1

$current = 0;
$antwoord1 = 0;

foreach (str_split($program) as $kleur) {

    $target = $kleuren[$kleur];

    $afstand = ($target - $current + 6) % 6;

    if ($afstand == 0) {
        $afstand = 6;
    }

    $antwoord1 += $afstand;
    $current = $target;
}

// PART 2

$aantal = array_count_values(str_split($program));

foreach ($kleuren as $kleur => $positie) {
    if (!isset($aantal[$kleur])) {
        $aantal[$kleur] = 0;
    }
}

$current = 0;
$antwoord2 = 0;

while (array_sum($aantal) > 0) {

    $besteKleur = '';
    $besteAfstand = -1;

    foreach ($aantal as $kleur => $count) {

        if ($count <= 0) {
            continue;
        }

        $target = $kleuren[$kleur];

        $afstand = ($target - $current + 6) % 6;

        if ($afstand == 0) {
            $afstand = 6;
        }

        if ($afstand > $besteAfstand) {
            $besteAfstand = $afstand;
            $besteKleur = $kleur;
        }
    }

    $antwoord2 += $besteAfstand;
    $current = $kleuren[$besteKleur];
    $aantal[$besteKleur]--;
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Dag 2</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>🎄 Dag 2 🎄</h1>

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