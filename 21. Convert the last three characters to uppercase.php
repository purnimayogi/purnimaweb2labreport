<?php
function uppercaseLastThree($str)
{
    if (strlen($str) < 3) {
        return strtoupper($str);
    }

    return substr($str, 0, -3)
           . strtoupper(substr($str, -3));
}

echo uppercaseLastThree("computer");
?>