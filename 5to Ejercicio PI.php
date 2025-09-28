<?php
 $array = [5, 10, 20, 30];

 $numeroBuscar = 30;

 $encontrado = false;

 for($i = 0; $i < count($array); $i++){
    if($array[$i] === $numeroBuscar){
        echo "El numero a buscar esta en la posicion $i";
        $encontrado = true;
        break;
    }
 }

?>