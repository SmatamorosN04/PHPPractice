<?php
class Product{
    protected $name;
    protected $price;
    protected $stock;
    private static $products = [];

    public function __construct($name, $price, $stock){
        $this->name = $name;
        $this->price = $price;
        $this->stock = $stock;
    }

    // Getters
    public function getName(){
        return $this->name;
    }

    public function getPrice(){
        return $this->price;
    }

    public function getStock(){
        return $this->stock;
    }

    public function setName($name){
        $this->name = $name;
    }

    public function setPrice($price){
        $this->price = $price;
    }

    public function setStock($stock){
        $this->stock = $stock;
    }

    public function getPriceInfo(){
        return "El precio de " . $this->name . " es de $" . $this->price;
    }

    public function getStockInfo(){
        return "Hay " . $this->stock . " unidades de " . $this->name;
    }

    public function getProductInfo(){
        return [
            'name' => $this->name,
            'price' => $this->price,
            'stock' => $this->stock
        ];
    }
}
 class ProductManager{
    private $products = [];

    public function create($name, $price, $stock){
        $product = new Product($name, $price, $stock);
        $this->products[] = $product;
        return "Producto '" . $name . "' creado exitosamente.";
    }

    public function listAll(){
        if (empty($this->products)) {
            return "No hay productos registrados.";
        }

        $list = "Lista de productos:\n";
        foreach ($this->products as $index => $product) {
            $list .= ($index + 1) . ". " . $product->getProductInfo()['name'] . 
                     " - Precio: $" . $product->getProductInfo()['price'] . 
                     " - Stock: " . $product->getProductInfo()['stock'] . "\n";
        }
        return $list;
    }

    public function findByName($name){
        foreach ($this->products as $product) {
            if (strtolower($product->getName()) === strtolower($name)) {
                return $product;
            }
        }
        return null;
    }

    public function findByIndex($index){
        if (isset($this->products[$index])) {
            return $this->products[$index];
        }
        return null;
    }

    public function update($index, $name = null, $price = null, $stock = null){
        if (!isset($this->products[$index])) {
            return "Producto no encontrado.";
        }

        $product = $this->products[$index];
        
        if ($name !== null) {
            $product->setName($name);
        }
        if ($price !== null) {
            $product->setPrice($price);
        }
        if ($stock !== null) {
            $product->setStock($stock);
        }
        
        return "Producto actualizado exitosamente.";
    }

    public function delete($index){
        if (!isset($this->products[$index])) {
            return "Producto no encontrado.";
        }

        $deletedProduct = $this->products[$index]->getName();
        unset($this->products[$index]);
        $this->products = array_values($this->products);
        
        return "Producto '" . $deletedProduct . "' eliminado exitosamente.";
    }

    public function getCount(){
        return count($this->products);
    }

    public function isEmpty(){
        return empty($this->products);
    }
}
?>