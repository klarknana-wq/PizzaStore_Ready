<?php

declare(strict_types=1);

namespace PizzaLibrary\Pizza;


class MargheritaPizza extends Pizza
{
    public function __construct()
    {
        parent::__construct(
            'Маргарита',
            'Томатный',
            ['Моцарелла', 'Помидоры', 'Базилик']
        );
    }
}
