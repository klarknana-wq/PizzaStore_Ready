<?php

declare(strict_types=1);

namespace PizzaLibrary\Pizza;


class PepperoniPizza extends Pizza
{
    public function __construct()
    {
        parent::__construct(
            'Пепперони',
            'Томатный',
            ['Моцарелла', 'Пепперони']
        );
    }
}
