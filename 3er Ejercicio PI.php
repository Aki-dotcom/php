<?php
 $numero = 5;

 if ($numero < 2 || $numero > 100) {
    echo "Número fuera de rango.\n";
 } else {
    $esPrimo = true;
    for ($i = 2; $i < $numero; $i++) {
        if ($numero % $i == 0) {
            $esPrimo = false;
            break;
        }
    }

    if ($esPrimo) {
        echo "$numero es primo.";
    } else {
        echo "$numero NO es primo";
    }
 }
?>
