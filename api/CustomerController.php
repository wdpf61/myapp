<?php 

class CustomerController{

 function find($id){
    $customer= Customer::find($id);
    return compact('customer') ;
 }

}

?>