<div class="card">
    <h4 class="card-header">
        Edit Teacher
    </h4>
    <div class="card-body">
        <form action="<?=url("teacher/update")?>" method="post">

            <div class="mt-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" name="name" value="<?php echo $teacher->name ?>" >
                <input type="text" hidden  name="id" value="<?php echo $teacher->id ?>" >
            </div>

            <div class="mt-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" name="email"  value="<?php echo $teacher->email ?>">
            </div>
            <div class="mt-3">
                <input type="submit" class="btn btn-primary" name="btn_submit">
            </div>

        </form>
    </div>
</div>