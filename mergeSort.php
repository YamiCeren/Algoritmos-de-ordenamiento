<?php
function mergeSort($arr) {
    if (count($arr) <= 1) return $arr;

    $middle = count($arr) / 2;
    $left = array_slice($arr, 0, $middle);
    $right = array_slice($arr, $middle);

    return merge(mergeSort($left), mergeSort($right));
}

function merge($left, $right) {
    $result = [];

    while (count($left) && count($right)) {
        if (strcasecmp($left[0], $right[0]) <= 0) {
            $result[] = array_shift($left);
        } else {
            $result[] = array_shift($right);
        }
    }

    return array_merge($result, $left, $right);
}

$palabras = ["manzana", "banana", "kiwi", "pera", "uva"];
$ordenadas = mergeSort($palabras);
echo "Lista ordenada: " . implode(", ", $ordenadas);

?>
