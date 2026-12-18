# PizzaLibrary

Простая PHP-библиотека для создания пиццы и оформления заказов.

## Требования

- PHP 8.1 или выше
- Composer 2

## Установка для разработки

В корне библиотеки выполните:

```bash
composer install
```

## Проверка качества кода

```bash
composer analyse
composer cs-check
```

## Подключение в другом локальном проекте

В `composer.json` проекта-потребителя добавьте локальный path-репозиторий:

```json
"repositories": [
    {
        "type": "path",
        "url": "../PizzaLibrary",
        "options": {
            "symlink": true
        }
    }
],
"require": {
    "yourname/pizza-library": "*"
}
```

Затем выполните `composer update`.

## Использование

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use PizzaLibrary\\PizzaStore\\PizzaStore;

$store = new PizzaStore();
$store->orderPizza('margherita');
```

## Доступные типы

- `margherita`
- `pepperoni`
- `cheese`
