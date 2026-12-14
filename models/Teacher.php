<?php
class Teacher
{
    public $name, $email;
    function __construct($name, $email)
    {
        $this->name = $name;
        $this->email = $email;
    }
    function save()
    {
        global $db;
        $stmt = $db->query("insert into teachers(name , email)values('$this->name', '$this->email')");
        return $db->insert_id;
    }
    static function all()
    {
        global $db;
        $stmt = $db->query("select * from teachers")->fetch_all(MYSQLI_ASSOC);
        return array_map(fn($data) => (object)$data, $stmt);
    }

    static function find($id)
    {
        global $db;
        $stmt = $db->query("select * from teachers where id= $id")->fetch_object();
        return $stmt;
    }

    function update($id)
    {
        global $db;
        $stmt = $db->query("update teachers set name='$this->name', email='$this->email' where id=$id");
        return $stmt;
    }

    static function delete($id)
    {
        global $db;
        $stmt = $db->query("delete from teachers where id= $id");
        return $stmt;
    }
}
