<div class="card">
     <div class="card-header d-flex justify-content-between">
        <h4>All Orders</h4>
        <a class="btn btn-info" href="<?= url("order/create") ?>">Create Order</a>
    </div>
     <div class="card-body">
        <table class="table table-striped">
            <thead>
                 <tr>
                     <th>Id</th>
                     <th>Name</th>
                     <th>phone</th>
                     <th>Date</th>
                     <th>payment_method</th>
                 </tr>
            </thead>
            <tbody>
              <?php foreach($orders as $order):?>
              <?php //foreach($employees['data'] as $emp):?>
                <tr>
                     <th><?= $order->id ?></th>
                     <th><?= $order->name ?></th>
                     <th><?= $order->phone ?></th>
                     <th><?= $order->date ?></th>
                     <th><?= $order->payment_method ?></th>
                     <th>
                         <a class="btn btn-info" href="<?= url("order/show/$order->id") ?>">Show</a>
                         
                     </th> 
                 </tr>
               <?php endforeach ?>
            </tbody>
        </table>

       
       


     </div>
</div>