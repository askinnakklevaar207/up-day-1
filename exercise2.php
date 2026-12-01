<?php

$data = "молоко:80, хлеб:45, сыр:320, яблоки:150, кофе:450";
$names=[];
$prices = [];

$items=explode(",", $data);

foreach ($items as $item) {
    $parts=explode(":", trim($item));
    $names[]=$parts[0];
    $prices[]=(int)$parts[1];
}

function formatPrice($p){
    return $p . "руб.";
}

$total=array_sum($prices);
$expensive=max($prices);
$cheapest=min($prices);
$average=round(array_sum($prices) / count($prices));

echo "Общая сумма: " . formatPrice($total) ."<br>";

$expensiveName=$names[array_search($expensive, $prices)];
$cheapName=$names[array_search($cheapest, $prices)];

echo "Самый дорогой товар: " . $expensiveName . "-" . formatPrice($expensive) ."<br>";
echo "Самый дешёвый товар: " . $cheapName. "-" . formatPrice($cheapest) ."<br>";
echo "Средняя цена: " . formatPrice($average) ."<br>";

$sort($names);

echo "Товары по алфавиту: " . implode(",", $names) ."<br>";