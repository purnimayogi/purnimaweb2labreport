<?php
function getValue($arr, $index)
{
    if (isset($arr[$index])) {
        return $arr[$index];
    } else {
        return "Invalid index";
    }
}

$fruits = array("Apple", "Mango", "Banana");

echo getValue($fruits, 1);
?>