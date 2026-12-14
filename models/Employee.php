<?php

class Employee
{
    public $name, $job_title;
    function __construct($name, $job_title)
    {
        $this->name = $name;
        $this->job_title = $job_title;
    }
    function save()
    {
        global $db;
        $stmt = $db->query("insert into employees (name, job_title) values('$this->name' , '$this->job_title')");
        return $db->insert_id;
    }

    static function all()
    {
        global $db;
        $stmt = $db->query("select * from employees")->fetch_all(MYSQLI_ASSOC);
        return array_map(fn($data)=>(object)$data, $stmt);
    }

    static function find($id)
    {
        global $db;
        $stmt = $db->query("select * from employees where id=$id")->fetch_object();
        return  $stmt;
    }
    function update($id)
    {
        global $db;
        $stmt = $db->query("update employees set name='$this->name', job_title='$this->job_title'
          where id = $id;
         ");
        return $stmt;
    }
    static function delete($id)
    {
        global $db;
        $stmt = $db->query("delete from employees where id = $id");
        return $stmt;
    }

    public static function paginate($limit = 10)
    {
        global $db;

        $page = $_GET['page'] ?? 1;
        $offset = ($page - 1) * $limit;

        $total = self::count();
        $pages = ceil($total / $limit);

        $stmt = $db->prepare("SELECT * FROM employees LIMIT ? OFFSET ?");
        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        return [
            "data" => array_map(fn($data) => (object)$data, $result),
            "pages" => $pages,
            "current" => $page
        ];
    }

    public static function count()
    {
        global $db;
        $result = $db->query("SELECT COUNT(*) AS total FROM employees");
        return $result->fetch_object()->total;
    }
}
