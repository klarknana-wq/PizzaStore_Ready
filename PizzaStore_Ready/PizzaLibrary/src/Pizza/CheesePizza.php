<?php

declare(strict_types=1);

namespace PizzaLibrary\Pizza;


class CheesePizza extends Pizza
{
    public function __construct()
    {
        parent::__construct(
            'Сырная',
            'Сливочный',
            ['Моцарелла', 'Чеддер', 'Пармезан']
        );
    }
}
