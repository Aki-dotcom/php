<?php

 $numero = 30;
 $suma = 0;

 for ($i = 2; $i <= $numero; $i+=2 ){
    $suma += $i;
 }

 echo "La suma de todos los numeros pares desde 1 hasta $numero: $suma";
 
?>