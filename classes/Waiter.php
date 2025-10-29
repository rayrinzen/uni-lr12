<?php


require_once 'Employee.php';
require_once 'Dish.php'; 

class Waiter extends Employee
{
    public function getRoleInfo()
    {
        return "Офіціант";
    }

    public function work()
    {
   
        return "<p class='log-entry'>Офіціант <strong>{$this->name}</strong> перевіряє столики.</p>";
    }

   
    public function takeOrder(Dish $dish, $tableNumber)
    {
     
        return "<p class='log-entry'><strong>{$this->name}</strong> прийняв замовлення на '{$dish->getDishInfo()}' для столика №{$tableNumber}.</p>";
    }
}