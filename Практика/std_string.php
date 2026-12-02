<h1>стандартные функции для строк</h1>
<h2>Получение длины - strlen</h2>
<?php
$str = 'Hello , world';
$strR = 'Привет , мир';
echo 'Длина str ' . strlen($str) . ' 
символов', '<br>';
echo 'Длина strR' . mb_strlen($strR) . 'символов' , '<br>';
?>
<h2>strpos-поиск подстроки</h2>
<?php
$pos = strpos($str , 'world');
echo "позиция world-$pos", '<br>';
$pos = mb_strpos($strR,'мир');
echo "позиция 'мир'-$pos", '<br>';
?>
<h2>изменение регистра-strtolower</h2>
<?php
$strlow=strtolower($str);
echo $strlow;
?>
<h2> Перевод строки в массив - explode</h2>

<?php
$str1='Работа со строками';
$words=explode (' ', $str1);
var_dump($words)
?>
<h2> Перевод массив в строку- implode</h2>
<?php
$str2=implode(',', $words);
echo $str2
?>