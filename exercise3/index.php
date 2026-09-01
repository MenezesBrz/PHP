<?php 

$number1 = 10;
$number2 = 20;
$operation = "+";

function calculate($operation, $number1, $number2){ 
    switch ($operation) {
        case "+":
            return $number1 + $number2;
            break;
        case "-":
            return $number1 - $number2;
            break;
        case "*":
            return $number1 * $number2;
            break;
        case "/":
            return $number1 / $number2;
            break;
        default:
        return"You must use a valid operation";                
    }
}
echo calculate($operation, $number1, $number2);
?>