<?php

declare(strict_types=1);

namespace Rivan\PizzaApp;

use Rivan\PizzaFactoryLib\Pizza;
use Rivan\PizzaFactoryLib\PizzaStore;


final class VeggiePizza extends pizza
{
    public function __construct()
    {
        parent::__construct('Овощная', 'базиликовый', ['перец', 'оливки', 'шампиньоны']);
    }
}
