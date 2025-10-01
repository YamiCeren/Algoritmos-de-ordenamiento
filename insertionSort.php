<?php
function insertionSort($arr) {
    $n = count($arr);
    for ($i = 1; $i < $n; $i++) {
        $key = $arr[$i];
        $j = $i - 1;

        while ($j >= 0 && strcasecmp($arr[$j], $key) > 0) {
            $arr[$j + 1] = $arr[$j];
            $j--;
        }
        $arr[$j + 1] = $key;
        echo "Paso $i: " . implode(", ", $arr) . "\n";
    }

    echo "Lista ordenada: " . implode(", ", $arr) . "\n";
    return $arr;
}

$nombres = ["Carlos", "Ana", "Luis", "Beatriz", "Pedro"];
insertionSort($nombres);
?>