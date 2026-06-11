<?php

$stroka = "AAB213242233555555555";
$massiv = str_split($stroka);

$rezultat = [];

for ($i = 0; $i < count($massiv); $i++) { //обычный цикл
    if ($i == 0 || $massiv[$i] != $massiv[$i - 1]) { //сначало проверяет первое ли число или проверяет что предыдущий символ похож ли
        $rezultat[] = $massiv[$i];
    }
}

print_r($rezultat);
?>