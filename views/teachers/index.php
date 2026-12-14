<div class="col-12">
    <div class="card">
        <div class="card-header border-0 d-flex justify-content-between">
            <h5>All Teachers</h5>
            <a class="btn btn-secondary" href="<?= url("teacher/create") ?>">Create Teacher</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive app-scroll">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($teachers as $teacher) {
                            $edit_url= url("teacher/edit/$teacher->id");
                            $delete_url= url("teacher/delete/$teacher->id");

                            echo "
                <tr>
                    <td>$teacher->id</td>
                    <td>$teacher->name</td>
                    <td>$teacher->email</td>
                    <td> 
                     <a class='btn btn-info'
                     href='$edit_url'>
                    Edit
                    </a>

                    <a class='btn btn-danger'
                    onclick='return confirm(\"Are you sure?\")'
                    href='$delete_url'>
                    Delete
                    </a>
                   </td> 
               </tr>
             ";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>