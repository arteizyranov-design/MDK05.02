<?php
//Дана строка. Проверить является ли она палиндромом (читается одинако слева и справа).
//Результат вместе с исходной строкой вывести на экран.
//Реализуйте функцию palindrom($str), принимающую строку и выводящую true,
//если строка палиндром и false, если нет.

function palindrom($str) {
    $len = 0;
    while (isset($str[$len])) {
        $len++;
    }

    $rev = '';
    for ($i = $len - 1; $i >= 0; $i--) {
        $rev .= $str[$i];
    }

    if ($str == $rev) {
        return true;
    } else {
        return false;
    }
}

$str = "level";
echo $str . " — ";
var_dump(palindrom($str));
 fvhcnpokv;j;opikfch