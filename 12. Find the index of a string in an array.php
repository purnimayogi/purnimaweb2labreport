<?php
function findIndex($arr, $str)
{
    $index = array_search($str, $arr);

    if ($index !== false) {
        return $index;
    } else {
        return "String not found";
    }
}

$colors = array("Red", "Blue", "Green");

echo findIndex($colors, "Blue");
?>