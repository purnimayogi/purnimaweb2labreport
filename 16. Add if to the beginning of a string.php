<?php
function addIf($str)
{
    if (str_starts_with($str, "if")) {
        return $str;
    } else {
        return "if " . $str;
    }
}

echo addIf("you are happy");
?>