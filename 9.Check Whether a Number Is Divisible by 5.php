<?php
function divisibleByFive($num)
{
    if ($num % 5 == 0) {
        return true;
    } else {
        return false;
    }
}

var_dump(divisibleByFive(25));
?>