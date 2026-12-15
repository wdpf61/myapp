<?php
class OrderController
{


  function index()
  {
    $orders = Order::all();
    view("orders/index", compact("orders"));
  }

  function show($id)
  {
    $order = Order::find($id);
    $order_details = Order::show($id);
    view("orders/show", compact("order", "order_details"), null);
  }


  function create()
  {
    $customers = Customer::all();
    $products = Product::all();
    view("orders/create", compact("customers", "products"), null);
  }
}
