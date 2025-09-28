<?php
function factorial($numero){
    if ($numero <= 1){
        return 1;
    }else {
        return $numero * factorial ($numero - 1);
    }
}
echo factorial(5);
?>