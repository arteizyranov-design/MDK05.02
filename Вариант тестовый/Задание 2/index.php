<?php
//В строке имеется одна точка с запятой (;).
//Подсчитать количество символов от (;), не включая его, до конца строки.
//Реализуйте функцию countLettersAfter($str, $sim), принимающую параметрами
//строку и символ и возвращающую число символов после первого вхождения заданного символа.
//Задайте строку и выведите результат на экран.
function countLettersAfter($str, $sim) {
    $count = 0;
    $found = false;

    for ($i = 0; isset($str[$i]); $i++) {
        if ($found) {
            $count++;
        }
        if ($str[$i] == $sim) {
            $found = true;
        }
    }

    return $count;
}

$str = "Hello; world!";
echo countLettersAfter($str, ";");
