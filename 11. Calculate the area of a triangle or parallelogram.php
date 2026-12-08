<?php
function calculateArea($base, $height, $shape)
{
    if ($shape == "triangle") {
        return 0.5 * $base * $height;
    } elseif ($shape == "parallelogram") {
        return $base * $height;
    } else {
        return "Invalid shape";
    }
}

echo calculateArea(10, 6, "triangle");
?>