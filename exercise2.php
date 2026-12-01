<?php

$fizzcount = 0;

for ($i=1; $i<=30; $i++){
    if($i & 3===0 && 5===0){
        $value="FizzBuzz";
        $fizzcount++;
    }elseif($i%3===0){
        $value="Fizz";
        $fizzcount++;
    }elseif($i%5===0){
        $value="Buzz";
        $fizzcount++;
    }else{
        $value=$i;
    }

    if($i%2===0){
        $parity="чётное";
    }else{
        $parity='нечётное';
    }

    echo $value . " (" . $parity . ")<br>";
}

echo "<br>Fizz был напечатано: " . $fizzcount . " раз<br>";