<div class="card">
     <div class="card-header d-flex justify-content-between">
        <h4>All Receipts</h4>
        <a class="btn btn-info" href="<?= url("receipt/create") ?>">Create Receipt</a>
    </div>
     <div class="card-body">
        <table class="table table-striped">
            <thead>
                 <tr>
                     <th>Id</th>
                     <th>Name</th>
                     <th>Department</th>
                     <th>Date</th>
                     <th>payment_method</th>
                 </tr>
            </thead>
            <tbody>
              <?php foreach($receipts as $rec):?>
              <?php //foreach($employees['data'] as $emp):?>
                <tr>
                     <th><?= $rec->id ?></th>
                     <th><?= $rec->student ?></th>
                     <th><?= $rec->department ?></th>
                     <th><?= $rec->date ?></th>
                     <th><?= $rec->payment_method ?></th>
                     <th>
                         <a class="btn btn-info" href="<?= url("receipt/edit/$rec->id") ?>">Show</a>
                         
                     </th> 
                 </tr>
               <?php endforeach ?>
            </tbody>
        </table>

       
       


     </div>
</div>