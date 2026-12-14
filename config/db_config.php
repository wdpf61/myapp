<?php 

 define("BASE_URL", "http://localhost/batch73/myapp/");
 date_default_timezone_set("Asia/Dhaka");

 define("HOST", "localhost");
 define("DBNAME", "akiz_school");
 define("USERNAME", "root");
 define("PASSWORD", "");
 define("PORT", "3306");
 
 try{
   $db= new mysqli(HOST, USERNAME, PASSWORD, DBNAME,PORT);
//    echo "database connected successfully";
 }catch(Throwable $th){
    echo $th->getMessage();
 }
 
?>