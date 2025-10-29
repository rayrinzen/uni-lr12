<?php


class Dish
{
    private $name;
    private $price;
    private $category;

    public function __construct($name, $price, $category)
    {
        $this->name = $name;
        $this->price = $price;
        $this->category = $category;
    }

    public function getDishInfo()
    {
        return $this->name . " (" . $this->category . ")";
    }

    public function getPrice()
    {
        return $this->price;
    }
}