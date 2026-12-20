<?php

declare(strict_types=1);

namespace Rivan\PizzaApp;

use Rivan\PizzaFactoryLib\Pizza;
use Rivan\PizzaFactoryLib\PizzaStore;
use InvalidArgumentException;

final class LocalPizzaStore extends pizzaStore
{
    protected function createPizza(string $type): Pizza
    {
        return match ($type) {
            'cheese' => new CheesePizza(),
            'pepperoni' => new PepperoniPizza(),
            'veggie' => new VeggiePizza(),
            default => throw new InvalidArgumentException("Неизвестный тип пиццы: {$type}"),
        };
    }
}
