<?php

class car {
    
    protected $motor;
    protected $color;
    protected $brand; 
    protected $MotorType;

    public function __construct( $motor, $color, $brand, $MotorType ){
        $this->motor=$motor;
        $this->color=$color;
        $this->brand=$brand;
        $this->MotorType=$MotorType;
    }
    public function getDescription(){
        return"The car of the brand" . $this->brand . "with the motor" . $this->motor . "The motor is" . $this->MotorType . "and the color is" . $this->color;
    }
}
$car = new car("45LM34g6", "red", "Toyota", "DIESEL");
//echo $car->getDescription();
echo $car= $color;
?>