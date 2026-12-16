<?php


$test = 100;
echo "först är variabeln: " . $test . "<br>";
var_dump($test); 

echo "<br><br>";

$test = "hundra";
echo "Nu är variabeln: " . $test . "<br>";
var_dump($test); 
echo "<hr>";

$matte = 5 + 5;
$text = 5 . 5;

echo "5 + 5 blir: ";
var_dump($matte); 
echo "<br>";

echo "5 . 5 blir: ";
var_dump($text); 

echo "<hr>";


echo "1 == true: ";
var_dump(1 == true); 
echo "<br>";

echo "1 === true: ";
var_dump(1 === true); 
echo "<br><br>";

echo "5 == '5': ";
var_dump(5 == "5");
echo "<br>";

echo "5 === '5': ";
var_dump(5 === "5");
echo "<br><br>";

echo "0 == false: ";
var_dump(0 == false); 
echo "<br>";

echo "0 === false: ";
var_dump(0 === false); 
echo "<br><br>";

echo "'0' == false: ";
var_dump("0" == false); 
echo "<br>";

echo "'0' === false: ";
var_dump("0" === false); 

