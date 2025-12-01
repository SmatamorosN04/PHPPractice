<?php

Class employer{
    protected $name;
    protected $salary; 


    public function __construct($name, $salary){
        $this -> name =$name; 
        $this -> salary = $salary;
    }

    public function infoEmployer(){
        return "el empleado" .  $this->name . "gana" .  $this->salary;
    }

}
 Class Manager extends employer{
    private $bonus;
    
    public function __construct($name, $salary, $bonus){
        parent::__construct($name, $salary);
        $this -> bonus=$bonus;
    }

    public function totalSalary(){
        return $this->salary + $this->bonus;

    }

    public function getInfoManager(){
        return "El salario del Gerente" . $this->name . "con salario base de " . $this->salary . "con bono de "
        . $this->bonus . "Gana un total de " . $this->totalSalary();
    }
 }
 $empleado = new employer("Carlos", 500);
echo $empleado->infoEmployer() . "\n";

$gerente = new manager("Ana", 1000, 300);
echo $gerente->getInfoManager() . "\n";
?>