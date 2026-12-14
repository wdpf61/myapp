<div class="card">
    <h4 class="card-header">
        Create Teacher
    </h4>
    <div class="card-body">
        <form action="<?=url("teacher/save")?>" method="post">

            <div class="mt-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" name="name">
            </div>

            <div class="mt-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" name="email">
            </div>
            <div class="mt-3">
                <input type="submit" class="btn btn-primary" name="btn_submit">
            </div>

        </form>
    </div>
</div>