<div class="card">
     <div class="card-header d-flex justify-content-between">
        <h4>All Employees</h4>
        <a class="btn btn-info" href="<?= url("employee/create") ?>">Create Employee</a>
    </div>
     <div class="card-body">
        <table class="table table-striped">
            <thead>
                 <tr>
                     <th>Id</th>
                     <th>Name</th>
                     <th>Job Title</th>
                     <th>Action</th>
                 </tr>
            </thead>
            <tbody>
              <?php foreach($employees['data'] as $emp):?>
              <?php //foreach($employees['data'] as $emp):?>
                <tr>
                     <th><?= $emp->id ?></th>
                     <th><?= $emp->name ?></th>
                     <th><?= $emp->job_title ?></th>
                     <th>
                         <a class="btn btn-info" href="<?= url("employee/edit/$emp->id") ?>">Edit</a>
                         <a onclick="return confirm('Are you sure?')" class="btn btn-danger" href="<?= url("employee/delete/$emp->id") ?>">Delete</a>
                     </th> 
                 </tr>
               <?php endforeach ?>
            </tbody>
        </table>

       
        <?php echo pageNumber($employees) ?>


     </div>
</div>