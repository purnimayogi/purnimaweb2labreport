<?php
function sameLength($a, $b)
{
    if (strlen($a) == strlen($b)) {
        return true;
    } else {
        return false;
    }
}

var_dump(sameLength("Ram", "Sita"));
?>