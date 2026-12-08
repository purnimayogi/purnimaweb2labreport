<?php
function repeatFirstTwo($str)
{
    if (strlen($str) < 2) {
        return $str;
    } else {
        return str_repeat(substr($str, 0, 2), 4);
    }
}

echo repeatFirstTwo("Hello");
?>