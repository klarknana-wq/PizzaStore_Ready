PIZZASTORE — ГОТОВЫЙ ИСХОДНЫЙ ПРОЕКТ

В архиве две папки:
- PizzaLibrary — библиотека с классами Pizza и PizzaStore, настройками PHPStan и PHP_CodeSniffer.
- PizzaProject — отдельный проект, который подключает библиотеку локально через Composer.

ЧТО СДЕЛАТЬ ПОСЛЕ РАСПАКОВКИ

1. Установите PHP 8.1+ и Composer.
2. Распакуйте архив так, чтобы PizzaLibrary и PizzaProject находились в одной общей папке.
3. Откройте терминал в PizzaLibrary и выполните:
   composer install
4. В PizzaLibrary выполните проверки:
   composer analyse
   composer cs-check
5. Откройте терминал в PizzaProject и выполните:
   composer update
6. Запустите пример:
   php index.php

ВАЖНО
- В composer.json используется имя пакета yourname/pizza-library.
  Можно оставить его как есть для локального задания или заменить одинаково
  в composer.json обеих папок.
- Папки vendor и composer.lock намеренно не включены: Composer создаст их
  при выполнении команд.
- Локальный path-репозиторий рассчитан на сохранение обеих папок рядом.
- Перед сдачей проверьте требования преподавателя к комментариям и Git.
