<?php

require_once 'Cat.php';
require_once 'Lion.php';

$animal = new Animal();
$lion = new Lion();
$cat = new Cat();

$animal->makeSound();
$lion->makeSound();
$cat->makeSound();

?>