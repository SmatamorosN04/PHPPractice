<?php

//practica de encapsulamiento 
class Account {
    private $NumberAccount;
    private $balance;

    public function __construct($NumberAccount, $balance){
        $this-> NumberAccount=$NumberAccount;
        $this -> balance =$balance;
}
    public function deposit($amount){
        if($amount > 0){
            $this -> balance += $amount;
            return "se hizo el deposito de $amount el saldo actual es de" . $this->balance;
        } else{
            return "como vas a depositar menos de 0?";
        }
    }
    public function withdraw($amount){
        if ($amount >0 && $amount <= $this->balance){
            $this->balance -= $amount;
            return "el retiro a sido exitoso se te resto $amount y te quedam" . $this->balance;
        }
        else{
            return "Eri pobre tu no tiene moni";
        }
    }
    public function balanceInfo(){
        return "Tiene el saldo de " . $this->balance;
    }
}



?>