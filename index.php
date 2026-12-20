<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Rivan\PizzaApp\LocalPizzaStore;

$store = new LocalPizzaStore();

$store->orderPizza('cheese');
echo PHP_EOL;

$store->orderPizza('pepperoni');
echo PHP_EOL;

$store->orderPizza('veggie');
