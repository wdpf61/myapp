<?php 

class ProductController{
   
 function find($id){
   $prodcut= Product::find($id);
   return compact("prodcut");
 }

}
?>