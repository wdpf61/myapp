<div class="col-md-12">
    <div class="row">
        <div class="col-md-10">
            <h1>All Student</h1>
        </div>
        <div class=" mt-3 col-md-2 float-md-end"><a class="btn  btn-primary" href="student/create">Create</a></div>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>age</th>
                <th>city</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($students as $key => $student) {
                $key++;
                echo "
                <tr>
                    <td>$key</td>
                    <td>{$student["name"]}</td>
                    <td>{$student["age"]}</td>
                    <td>{$student["city"]}</td>
                    <td>{$student["email"]}</td>
                    <td> 
                    <a class='btn btn-info' href='student/edit/{$student["id"]}'>Edit</a>
                    |<a onclick=\"return confirm('are you sure')\" class='btn btn-danger' 
                     href='student/delete/{$student["id"]}'>Delete</a>
                    </td>
                 </tr>
              ";
            }
            ?>
        </tbody>
    </table>
</div>