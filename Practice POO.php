<?php

//CLase book con propiedades y metodos para mostrar

Class Book{
    private $title;
    private $author;
    private $year_publisher;

    public function __construct($title, $author, $year_publisher){
            $this -> title=$title;
            $this -> author=$author;
            $this -> year_publisher = $year_publisher;
    }

    public function GetInfoBook(){
        return "El libro" . $this->title. "autor" . $this ->author. "se publico en" . $this -> year_publisher;
    }
}
 $title ="Azul";
$author = "Ruben Dario";
$year_publisher = "mil no se cuanto ";

$book = new Book($title, $author, $year_publisher);

echo $book->GetInfoBook();


?>