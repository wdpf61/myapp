<?php 

 class DashboardController{

    function index(){
        view("dashboard/index");
    }

    function report(){
       view("dashboard/sales_report", ["name"=>"Rashed"]);
    }



 }







?>