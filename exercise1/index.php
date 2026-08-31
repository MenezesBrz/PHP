<?php 

$age = 16;

if($age < 12){
    echo"You are a kid.";
} else if($age > 12 && $age <= 17){
    echo"You are a teenager.";
} else if($age > 17 && $age < 59){
    echo"You are an adult.";
} else if($age > 59 && $age < 120){
    echo"You are an elderly person.";
} else {
    echo"Please type a valid age.";
}

?>

