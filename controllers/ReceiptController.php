<?php

class ReceiptController
{
    function index()
    {
        $receipts= Receipt::all();
        view("receipts/index", compact("receipts"));
    }
    function create()
    {
        
    }
    function save()
    {
       
    }

    function edit($id)
    {
       $receipt= Receipt::find($id);
       $receipt_detail= Receipt::receipt_details($id);  
       view("receipts/show", compact("receipt", "receipt_detail"), null);
    }
    function update()
    {
        
    }

    function delete($id)
    {
       
    }


    
}
