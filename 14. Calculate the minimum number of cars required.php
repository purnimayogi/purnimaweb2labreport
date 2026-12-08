<?php
function requiredCars($people)
{
    return ceil($people / 5);
}

echo requiredCars(12);
?>