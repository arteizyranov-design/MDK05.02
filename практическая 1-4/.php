<?php
$numbers =
$evenNumbers = array_filter($numbers,function ($n){ //Фильтруем массив оставляя только четные числа с помощью анонимной функии
    return $n % 2 === 0;//ретурн остановка
});
if (empty($evenNumbers)){//проверяет на пустую переменную-тру-false
    echo "Чётных чисел в массиве нет";
} else {
    print_r($evenNumbers);
}
?>
<?php 
$numbers = [-3,5,0,10,2,-4];
$cubes = array_map(function($n){//map-создает массив пао условию  , для массива функция для возведения в степень
    return $n**3;
},$numbers );
print_r ($cubes);
?>
