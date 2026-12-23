<?php

// Session 2 – PHP Coding Practice
// Date: 23-12-2026

// 1. Display name and age
/*
$name = "Sanker";
$age = 40;

echo "My name is " . $name . " and my age is " . $age . PHP_EOL;
*/
// 2. Add three numbers
/*
$a = 10;
$b = 20;
$c = 30;

echo "The sum of a, b and c is " . ($a + $b + $c) . PHP_EOL;
*/
// 3. Check even or odd

/*
$number = intval(readline("Enter a number: "));

if ($number % 2 == 0){
    echo "Even number" . PHP_EOL;
}else {
    echo "Odd number" . PHP_EOL;
}
*/


// 4. Find largest of three numbers
/*
$a = intval(readline("Enter first number: "));
$b = intval(readline("Enter second number: "));
$c = intval(readline("Enter third number: "));

if ($a >= $b && $b >= $c){
    echo "The largest number is " . $a . PHP_EOL;
}elseif ($b >= $a && $b >= $c){
    echo "The largest number is " . $b . PHP_EOL;
}else {
    echo "The largest number is " . $c . PHP_EOL;
}
*/
// 5. Multiplication table of 5
/*
$number = 5;

for ($i = 1; $i <= 10; $i++) {
    $result = $number * $i;
    echo $number . " x " . $i . " = " . $result . PHP_EOL;
}
*/


// 6. Display five student names using foreach

$students = array("Sanker", "Ravi", "Priya", "Anita", "Sharma");

foreach ($students as $student) {
    echo "Student Name: " . $student . PHP_EOL;
}