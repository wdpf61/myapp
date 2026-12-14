<div class="card">
     <div class="card-header">
         <h4>Edit Employee</h4>
     </div>

     <div class="card-body ">
           <form action="<?=url("employee/update")?>" method="post">
               <div class="mb-3">
                 <label class="form-label" for="name">Name</label>
                 <input type="text" name="name" class="form-control" value="<?= $employee->name ?>">
                 <input type="text" hidden name="id" class="form-control" value="<?= $employee->id ?>">
               </div>
               <div class="mb-3">
                 <label class="form-label" for="job_title">Job Title</label>
                 <input type="text" name="job_title" class="form-control" value="<?= $employee->job_title ?>">
               </div>
               <div class="mb-3">
                 <input type="submit" name="btn_submit" class="btn btn-primary">
               </div>
           </form>
     </div>
</div>