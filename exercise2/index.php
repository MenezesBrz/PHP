<?php 

$number1 = 10;
$number2 = 20;
$operation = "+";

switch ($operation) {
    case "+":
        echo $number1 + $number2;
        break;
    case "-":
        echo $number1 - $number2;
        break;
    case "*":
        echo $number1 * $number2;
        break;
    case "/":
        echo $number1 / $number2;
        break;
    default:
        echo"You must use a valid operation";                
}


?>