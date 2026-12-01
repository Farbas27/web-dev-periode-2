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

arsort($teller);

$top3 = array_slice(array_keys($teller), 0, 3);

$antwoord = $top3[0] * $top3[1] * $top3[2];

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
    <h2>Antwoord</h2>
    <p class="resultaat"><?php echo $antwoord; ?></p>

    <a href="index.html">Terug</a>
</div>

</body>
</html>
