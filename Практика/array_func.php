<h1>Функции для массивов</h1>
<h2>Слияние массивов-array_merge()</h2>
<?php
$nums=[2,42,7,33];
$nums2=[4,8,13,44];
$res=array_merge($nums,$nums2);
var_dump($res);
?>
<h2>Замена ключей и значений местами-array_flip</h2>
<?php
var_dump(array_flip($nums
));
?>
<h2>поиск элемента-array_search</h2>
<?php
echo array_search(8, $res);
?>
