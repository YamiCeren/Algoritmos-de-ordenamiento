<?php
function bubbleSortDesc($arr) {
    $n = count($arr);
    echo "Lista original: " . implode(", ", $arr) . "\n";

    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] < $arr[$j + 1]) {
                // Intercambio
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
        echo "Paso " . ($i + 1) . ": " . implode(", ", $arr) . "\n";
    }

    echo "Lista ordenada: " . implode(", ", $arr) . "\n";
    return $arr;
}

$numeros = [5, 2, 9, 1, 7];
bubbleSortDesc($numeros);

?>