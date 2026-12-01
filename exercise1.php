<?php

$login = "osipov";

$letters = mb_strtoupper(mb_substr($login,0,3));
$numbers= rand(100, 999);
$symbols=["!", "#", "$", "%"];
$symbol=$symbols[rand(0, count($symbols)-1)];

$pass = $letters . $numbers . $symbol;

echo "Сгенерированный пароль: " . $pass ."<br>";
echo "Длина пароля: " . mb_strlen($pass) ."<br>";

if(mb_strlen($pass) < 8) {
    $pass = str_pad($pass, 8, "!");
}
echo "Итоговый пароль: " . $pass ."<br>";

$maskedPass = mb_substr($pass, 0, 2) . str_repeat("*", mb_strlen($pass) -2);
echo "Замаскированный пароль: ". $maskedPass ."<br>";