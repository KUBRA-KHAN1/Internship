
<?php

// INTRODUCTION

$name = "kubra";
$age = 19;

echo "Hello, my name is $name, & my age is $age.";
echo "<br><br>";


// CONDITIONS

$marks = 75;

if ($marks >= 80) {
    echo "Grade A";
}
elseif ($marks >= 60) {
    echo "Grade B";
}
else {
    echo "Keep Going";
}

echo "<br><br>";


// ARRAYS

$fruits = ["apple", "banana", "mango"];

echo $fruits[0];
echo "<br>";

echo $fruits[1];
echo "<br>";

echo $fruits[2];

echo "<br><br>";


// ARRAY WITH LOOP

foreach ($fruits as $fruit) {
    echo $fruit . "<br>";
}

echo "<br>";


// ASSOCIATIVE ARRAY

$person = [
    "name" => "Sam",
    "city" => "Lahore",
    "age" => 20
];

echo $person["name"];
echo "<br>";

echo $person["city"];
echo "<br>";

echo $person["age"];

echo "<br><br>";


// ASSOCIATIVE ARRAY WITH LOOP

foreach ($person as $key => $value) {
    echo $key . ": " . $value . "<br>";
}

echo "<br>";


// FUNCTION

function area($w, $h) {
    return $w * $h;
}

$result = area(5, 4);

echo "Area: " . $result;

echo "<br><br>";


// MULTIPLICATION TABLE WITH LOOP

$number = 5;

for ($i = 1; $i <= 10; $i++) {
    echo $number . " x " . $i . " = " . ($number * $i) . "<br>";
}

echo "<br>";


// FUNCTION WITH ARRAY

function findBiggest($numbers) {

    $biggest = $numbers[0];

    foreach ($numbers as $number) {

        if ($number > $biggest) {
            $biggest = $number;
        }

    }

    return $biggest;
}

$numbers = [10, 45, 20, 80, 30];

echo "Biggest Number: " . findBiggest($numbers);

//SCORE
function grade($score) {
    if ($score >= 80) { return "A"; }
    if ($score >= 60) { return "B"; }
    return "Keep going";
}
echo"<br><br>";

foreach ([95, 70, 40] as $score) {
    echo $score . " => " . grade($score) . "<br>";
}

?>
