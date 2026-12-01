<?php

$rub=15000;
$usdRate=92.5;
$eurRate=99.8;

$usd = $rub/$usdRate;
$eur = $rub/$eurRate;

$usd *=0.98;
$eur *=0.98;

echo "15000 руб. = " . number_format($usd, 2, '.', '') . "долларов (с учётом комиссии)<br>";
echo "15000 руб. = " . number_format($eur, 2, '.', '') . "евро (с учётом комиссии)<br>";

if ($usd<100){
    echo "сумма слишком мала для обмена<br>";
}