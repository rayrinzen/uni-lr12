<?php


class Restaurant
{
    private $name;
    private $staff = []; 
    private $menu = [];  

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function getName()
    {
        return $this->name;
    }

    public function hireEmployee(Employee $employee)
    {
        $this->staff[] = $employee;
    }

    public function addMenuItemToMenu(Dish $dish)
    {
        $this->menu[] = $dish;
    }

    public function getStaff()
    {
        return $this->staff;
    }

    public function getMenu()
    {
        return $this->menu;
    }
}