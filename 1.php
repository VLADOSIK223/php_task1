<?php

$input = readline("Введите число для проверки: ");


$input = trim($input);


$reversed = strrev($input);

echo "--------------------------\n";


if ($input === $reversed) {
    echo "Результат: Число $input — палиндром! \n";
} else {
    echo "Результат: Число $input — НЕ палиндром. \n";
}
