<?php
$limite = 50;

for ($num = 2; $num <= $limite; $num++) {
    $esPrimo = true;
    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0) {
            $esPrimo = false;
            break;
        }
    }
    if ($esPrimo) {
        echo $num . " ";
    }
}
?>
