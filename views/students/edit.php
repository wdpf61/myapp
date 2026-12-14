   <div class="col-md-12">
       <h1>Edit Student</h1>
       <form action="update" method="post">
           <div>
               <label class="form-label" for="name">Name</label>
               <input class="form-control" type="text" name="name" value="<?php echo $student->name ?>">
               <input type="text" hidden name="id" value="<?php echo $student->id ?>">
           </div>
           <div>
               <label class="form-label" for="address">City</label>
               <input class="form-control" type="text" name="city" value="<?php echo $student->city ?>">
           </div>
           <div>
               <label class="form-label" for="phone">AGE</label>
               <input class="form-control" type="text" name="age" value="<?php echo $student->age ?>">
           </div>
           <div>
               <label class="form-label" for="email">Email</label>
               <input class="form-control" type="text" name="email" value="<?php echo $student->email ?>">
           </div>
           <div class="mt-3">
               <input class="btn btn-primary" type="submit" name="btn_submit">
           </div>
       </form>

   </div>