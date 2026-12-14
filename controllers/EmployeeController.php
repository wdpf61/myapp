<?php

class EmployeeController
{
    function index()
    {
        $employees = Employee::paginate(2);
        view("employee/index", compact("employees"));
        //  ["employees"=>$employees]
    }
    function create()
    {
        view("employee/create");
    }
    function save()
    {
        if (isset($_POST["btn_submit"])) {
            $name = $_POST["name"];
            $job_title = $_POST["job_title"];

            $emp = new Employee($name, $job_title);
            $emp->save();
            redirect("employee");
        }
    }

    function edit($id)
    {
        $employee = Employee::find($id);
        view("employee/edit", compact("employee"));
    }
    function update()
    {
        if (isset($_POST["btn_submit"])) {
            $id = $_POST["id"];
            $name = $_POST["name"];
            $job_title = $_POST["job_title"];

            $emp = new Employee($name, $job_title);
            $emp->update($id);
            redirect("employee");
        }
    }

    function delete($id)
    {
        Employee::delete($id);
        redirect("employee");
    }


    function invoice(){
        view("invoice/student_fee_payslip",[], null);
    }
}
