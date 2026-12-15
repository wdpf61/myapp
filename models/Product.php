<?php
class Product
{
    public $name;
    public $price;
    public $photo;
    public $sku;
    public $uom;
    public $barcode;

    function __construct($name, $price, $photo, $sku,$uom, $barcode )
    {
        $this->name= $name;
        $this->price= $price;
        $this->photo= $photo;
        $this->sku= $sku;
        $this->uom= $uom;
        $this->barcode= $barcode;
    }

   function save(){
     global $db;
     $stmt = $db->query("insert into products(name, price, photo, sku, uom, barcode)
     values('$this->name', '$this->price', '$this->photo', '$this->sku', '$this->uom', '$this->barcode');
    ");
    return $stmt;
   }

   static function all()
    {
        global $db;
        $stmt = $db->query("select * from products");
        $products = $stmt->fetch_all(MYSQLI_ASSOC);
        return array_map(fn($data)=>(object) $data,  $products);
    }

    static function delete($id){
         global $db;
         $del= $db->query("delete from products where id=  $id");
         return $del;
    }

    static function find($id){
        global $db;
        $student= $db->query("SELECT * from products where id= $id");
        return $student->fetch_object();
    }
    function update($id){
        global $db;
        $product= $db->query("update products set 
        name='$this->name', 
        price='$this->price',
        photo='$this->photo',
        sku= '$this->sku'
        uom= '$this->uom'
        barcode= '$this->barcode'
        where id=$id
        ");
       return  $product;
    }
}
