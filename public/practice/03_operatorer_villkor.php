<?php

$age = 11;
$role = "student";

if ($age >= 18) {
    echo "Myndig<br>";
} else {
    echo "Omyndig<br>";
}

switch ($role) {
    case "student":
        echo "Studentpris<br>";
        break;
    default:
        echo "Standardpris<br>";
}


echo $age >= 15 ? "Får gå in" : "För ung";