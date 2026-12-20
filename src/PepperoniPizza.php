<?php

declare(strict_types=1);

namespace Rivan\PizzaApp;

use Rivan\PizzaFactoryLib\Pizza;
use Rivan\PizzaFactoryLib\PizzaStore;

final class PepperoniPizza extends Pizza
{
    public function __construct()
    {
        parent::__construct('Пепперони', 'острый томатный', ['пепперони', 'моцарелла']);
    }
}
