<?php

$items = ["bok", "penna", "dator"];
$user = ["name" => "Pelle", "role" => "student"];

echo $items[0] . ": " . $user["name"] . "<br>";


foreach ($user as $key => $value) {
    echo "$key: $value<br>";
}

$students = [
    ["name" => "Maja", "age" => 17, "betyg" => " C "],
    ["name" => "Noel", "age" => 18, "betyg" => " B "],
    ["name" => "Astrid", "age" => 17, "betyg" => " A "],
    ["name" => "Hugo", "age" => 19, "betyg" => " C "],
    ["name" => "Freja", "age" => 18, "betyg" => " B "],
];

echo "<ul>";

foreach ($students as $s) {
    echo "{$s['name']} ({$s['age']})";
}

echo "</ul>";


;
foreach ($students as $s) {
    echo "{$s [ 'name' ]} {$s ['betyg '] }";
}
