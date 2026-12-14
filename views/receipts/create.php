<div class="card">
     <div class="card-header">
         <h4>Create Employee</h4>
     </div>

     <div class="card-body ">
           <form action="<?=url("employee/save")?>" method="post">
               <div class="mb-3">
                 <label class="form-label" for="name">Name</label>
                 <input type="text" name="name" class="form-control">
               </div>
               <div class="mb-3">
                 <label class="form-label" for="job_title">Job Title</label>
                 <input type="text" name="job_title" class="form-control">
               </div>
               <div class="mb-3">
                 <input type="submit" name="btn_submit" class="btn btn-primary">
               </div>
           </form>
     </div>
</div>