<?php

declare(strict_types=1);

namespace PizzaLibrary\PizzaStore;

use InvalidArgumentException;
use PizzaLibrary\Pizza\CheesePizza;
use PizzaLibrary\Pizza\MargheritaPizza;
use PizzaLibrary\Pizza\PepperoniPizza;
use PizzaLibrary\Pizza\Pizza;


class PizzaStore
{

    public function orderPizza(string $type): Pizza
    {
        $pizza = $this->createPizza($type);
        $pizza->prepare();
        $pizza->cut();

        return $pizza;
    }


    public function createPizza(string $type): Pizza
    {
        return match ($type) {
            'margherita' => new MargheritaPizza(),
            'pepperoni' => new PepperoniPizza(),
            'cheese' => new CheesePizza(),
            default => throw new InvalidArgumentException(
                "Неизвестный тип пиццы: {$type}"
            ),
        };
    }
}
