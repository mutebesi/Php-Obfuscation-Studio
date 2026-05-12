<?php
/**
 * Example: Basic Functions
 * This script demonstrates standard procedural PHP.
 */

function calculate_total($price, $quantity, $tax_rate = 0.15) {
    $subtotal = $price * $quantity;
    $tax = $subtotal * $tax_rate;
    return $subtotal + $tax;
}

$items = [
    ['name' => 'Product A', 'price' => 100, 'qty' => 2],
    ['name' => 'Product B', 'price' => 50, 'qty' => 1],
];

foreach ($items as $item) {
    $total = calculate_total($item['price'], $item['qty']);
    echo "Item: {$item['name']} | Total: {$total}\n";
}
