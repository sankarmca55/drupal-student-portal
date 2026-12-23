<?php


/*Check positive or negative number
- Create $number = 10.
- If the number is greater than 0, print Positive number.
- Otherwise, print Negative number or zero.


$number = intval(readline("Enter a number: "));

if ($number > 0){
    echo "Positive number";
}elseif ($number < 0) {
    echo "Negative number";
}else {
    echo "Zero";
}
*/


/*2. Check voting eligibility
- Create $age = 40.
- If age is 18 or above, print Eligible to vote.
- Otherwise, print Not eligible to vote.*/

/*
$age = intval(readline("Enter your age: "));

if ($age >= 18) {
    echo "Eligible to vote";
}elseif ($age < 18) {
    echo "Not eligible to vote";
}else {
    echo "Invalid age";
}*/

/*3. Check even or odd number
- Create $number = 15.
- Use the modulus operator %.
- If the remainder is 0, print Even number.
- Otherwise, print Odd number
*/


/*$number = intval(readline("Enter a number:"));

if ($number % 2 == 0) {
    echo "Even number" . PHP_EOL;
}
else {
    echo "Odd number" . PHP_EOL;
}*/

/*
4. Find the greater number
- Create $a = 25 and $b = 40.
- Compare both numbers.
- Print which number is greater.
- If both are equal, print Both numbers are equal.*/


/*$a = 25;
$b = 40;

if ($a > $b) {
    echo "The greater number is A " . $a;
}elseif ($b > $a) {
    echo "The greater number is B " . $b;
} else {
    echo "Both numbers are equal";  
}*/

/*. Check pass or fail
- Create $marks = 75.
- If marks are 35 or above, print Pass.
- Otherwise, print Fail.*/

/*$marks = intval(readline("Enter your marks:"));

if ($marks >= 35) {
    echo "Pass";
}else {
    echo "Fail";
}*/

/*Student grade calculation
- Create $marks = 85.
- 90–100: Grade A
- 75–89: Grade B
- 60–74: Grade C
- 35–59: Grade D
- Below 35: Fail */

/*
$marks = intval(readline("Enter your marks:"));

if ($marks >= 90 && $marks <=100){
    echo "Grade A". PHP_EOL;
}else if ($marks >=75 && $marks <=90){
    echo "Grade B". PHP_EOL;
}else if($marks >=50 && $marks <= 75){
    echo "Grade C" . PHP_EOL;
}else if($marks >=35 && $marks <= 50){
    echo "Grade D" . PHP_EOL;
}else {
    echo "Fail" . PHP_EOL;
} */


/*Check username and password
- Create $username = "admin".
- Create $password = "12345".
- If both are correct, print Login successful.
- Otherwise, print Invalid username or password.
- Use && (AND).*/

/*
$username = readline("Enter username:");
$password = readline("Enter password:");


if ($username == "admin" && $password == "12345") {
    echo "Login successful";
}else {
    echo "Invalid username or password";
}
*/

/* 
**Check eligibility for a job**

- Create `$age = 25`.
- Create `$experience = 3`.
- If age is 21 or above AND experience is 2 or above, print `Eligible for the job`.
- Otherwise, print `Not eligible`.
*/

/*
$age = intval(readline("Enter your age: "));
$experience = intval(readline("Enter your experience in years: "));

if ($age >= 21 && $experience >= 2) {
    echo "Eligible for the job" . PHP_EOL;
} else {
    echo "Not eligible" . PHP_EOL;
}
*/

/*
Electricity bill calculation

Create $units = 150.

Apply these rates:
- Up to 100 units: ₹5 per unit.
- 101–200 units: ₹7 per unit.
- Above 200 units: ₹10 per unit.
Calculate the total bill using the applicable rate for all units.
*/

$units = intval(readline("Enter the number of units consumed: "));
$bill = 0;

if ($units <= 100) {
    $bill = $units * 5;
    echo "The total bill is 1: ₹" . $bill . PHP_EOL;
} elseif ($units <= 200) {
    $bill = $units * 7;
    echo "The total bill is 2: ₹" . $bill . PHP_EOL;
} else {
    $bill = $units * 10;
    echo "The total bill is 3: ₹" . $bill . PHP_EOL;
}