<?php

$slovo = "umpk";
$otrezok1 = "um";
$otrezok2 = "pk";

$bukvi = str_split($otrezok1 . $otrezok2);
$mozhno = true;

for ($i = 0; $i < strlen($slovo); $i++) {
    $found = false;
    for ($j = 0; $j < count($bukvi); $j++) {
        if ($slovo[$i] == $bukvi[$j]) {
            $bukvi[$j] = '';
            $found = true;
            break;
        }
    }
    if (!$found) {
        $mozhno = false;
        break;
    }
}

if ($mozhno == true) {
    echo 'можно';
} elseif ($mozhno == false) {
    echo 'не';}
?>