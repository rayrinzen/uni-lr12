<?php


require_once 'Person.php';

abstract class Employee extends Person
{
    private $salary;

    public function __construct($name, $salary)
    {
        parent::__construct($name); 
        $this->salary = $salary;
    }

    public function getSalary()
    {
        return $this->salary;
    }

    abstract public function work();
}