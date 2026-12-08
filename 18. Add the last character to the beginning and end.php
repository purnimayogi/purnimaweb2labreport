<?php
function addLastChar($str)
{
    $last = substr($str, -1);
    return $last . $str . $last;
}

echo addLastChar("Hello");
?>