<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use PizzaLibrary\PizzaStore\ItalianPizzaStore;
use PizzaLibrary\PizzaStore\PizzaStore;

echo "=== Обычная пиццерия ===" . PHP_EOL;

$store = new PizzaStore();
$store->orderPizza('margherita');

echo PHP_EOL;

$store->orderPizza('pepperoni');

echo PHP_EOL;

$store->orderPizza('cheese');

echo PHP_EOL;
echo "=== Итальянская пиццерия ===" . PHP_EOL;

$italianStore = new ItalianPizzaStore();
$italianStore->orderPizza('italian');
