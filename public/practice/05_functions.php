<?php

$taxRate = 0.25;

function addTax(float $amount, float $rate = 0.25): float
{
    return $amount * (1 + $rate);
}

function formatPrice(float $price): string
{
    return number_format($price, 2, ",", " ") . " kr";
}

$basePrice = 200;
$total = addTax($basePrice, $taxRate);

echo "Ursprungspris: " . formatPrice($basePrice) . "<br>";
echo "Med moms: " . formatPrice($total) . "<br>";