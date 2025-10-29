<?php

require_once 'classes/Restaurant.php';
require_once 'classes/Dish.php';
require_once 'classes/Waiter.php'; 

$restaurant = new Restaurant("Ресторасімо");


$waiter1 = new Waiter("Дмитро", 35000);
$waiter2 = new Waiter("Сергій", 32000);

$restaurant->hireEmployee($waiter1);
$restaurant->hireEmployee($waiter2);


$dish1 = new Dish("Борщ", 150, "Супи");
$dish2 = new Dish("Стейк", 480, "Основні страви");
$dish3 = new Dish("Салат Цезар", 220, "Салати");


$restaurant->addMenuItemToMenu($dish1);
$restaurant->addMenuItemToMenu($dish2);
$restaurant->addMenuItemToMenu($dish3);

$logEntries = [];


$logEntries[] = $waiter2->work();


$logEntries[] = $waiter1->takeOrder($dish2, 5);

require_once 'view.php';