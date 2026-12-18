<?php

declare(strict_types=1);

namespace PizzaLibrary\PizzaStore;

use PizzaLibrary\Pizza\MargheritaPizza;
use PizzaLibrary\Pizza\Pizza;


class ItalianPizzaStore extends PizzaStore
{
    
    public function createPizza(string $type): Pizza
    {
        if ($type === 'italian') {
            return new MargheritaPizza();
        }

        return parent::createPizza($type);
    }
}
