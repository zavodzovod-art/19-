<?php

$stroka = "AaDdGbHdTR123";

$zaglavnie = [];
$strochnie = [];
$chisla = [];

for ($i = 0; $i < strlen($stroka); $i++) {
    $simvol = $stroka[$i];

    if ($simvol >= 'A' && $simvol <= 'Z') {
        $zaglavnie[] = $simvol;
    } elseif ($simvol >= 'a' && $simvol <= 'z') {
        $strochnie[] = $simvol;
    } elseif ($simvol >= '0' && $simvol <= '9') {
        $chisla[] = $simvol;
    }
}

echo implode($zaglavnie) . "\n";
echo implode($strochnie) . "\n";
echo implode($chisla) . "\n";

?>