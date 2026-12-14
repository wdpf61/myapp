<?php 

class Order{



static function all(){
    global $db;
    $stmt= $db->query("
       select o.id, c.name, c.phone, o.payment_method, o.date, c.address, o.delivery_date from orders o
       join customers c on c.id= o.customer_id
    ")->fetch_all(MYSQLI_ASSOC) ;
    return array_map(fn($data)=>(object)$data, $stmt);
}



static function find($order_id){
    global $db;
    $stmt= $db->query("
       select * from orders o
       join customers c on c.id= o.customer_id where o.id= $order_id
    ")->fetch_object() ;
    return $stmt;
}

static function show($order_id){
    global $db;
    $stmt= $db->query("
       select * from order_details od
       join products p on p.id = od.product_id where order_id=$order_id;
    
    ")->fetch_all(MYSQLI_ASSOC) ;
     return array_map(fn($data)=>(object)$data, $stmt);
}




}

?>