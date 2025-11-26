<?php

echo "ЧТО СКАЗАЛ?!\n";


while (true) {
    $input = trim(fgets(STDIN));


    if ($input === "ПОКА!") {
        $bCount++;
    } else {
        $bCount = 0; 
    }

    if ($bCount === 3) {
        echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
        break;
    }


    $isShouting = mb_substr($input, -1) === "!";

    if ($isShouting) {
        $year = rand(1930, 1950);
        echo "НЕТ, НИ РАЗУ С {$year} ГОДА!\n";
    } else {
        echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
    }
}
