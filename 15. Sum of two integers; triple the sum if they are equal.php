<?php
function calculateSum($a, $b)
{
    if ($a == $b) {
        return 3 * ($a + $b);
    } else {
        return $a + $b;
    }
}

echo calculateSum(5, 5);
?>