<?php

declare(strict_types=1);

namespace Rivan\PizzaApp;

use Rivan\PizzaFactoryLib\Pizza;
use Rivan\PizzaFactoryLib\PizzaStore;


final class CheesePizza extends Pizza
{
    public function __construct()
    {
        parent::__construct('Сырная', 'томатный', ['моцарелла', 'пармезан']);
    }
}
