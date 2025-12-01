<?php

 abstract class Figure {
    protected $color;

    public function __construct($color){
        $this -> color=$color;
    }
   abstract public function calculateArea();

   public function getColor(){
    return $this->color;
   }
}

class Circle extends Figure{
    protected $ratio;

    public function __construct($color, $ratio){
        parent::__construct($color);
        $this -> ratio=$ratio;
    }
    public function calculateArea(){
        return M_PI * pow($this->ratio, 2);
    }
    
}

class Rectangle extends Figure{
    protected $base;
    protected $height;

    public function __construct($color, $base, $height){
        parent::__construct($color);
        $this-> base=$base;
        $this-> height=$height;
    }
    public function calculateArea(){
        return $this->base * $this->height;
    }

}

$Figures =[
    new Circle("Rojo", 5),
    new Rectangle("Azul", 4, 6),
    new Circle("Verde", 3)
];
foreach($Figures as $Figures){
       echo "Figura de color " . $figura->getColor() .
         " tiene área: " . $figura->calculateArea() . "\n";
}


?>