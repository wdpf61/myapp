<?php
class Receipt
{
    static function all()
    {
        global $db;
        $stmt = $db->query("SELECT r.id, r.date, r.payment_method, r.academic_year, s.name student, d.name department   FROM receipts r
        JOIN students s on  s.id = r.student_id
        JOIN departments d on d.id = s.department_id")->fetch_all(MYSQLI_ASSOC);
        return array_map(fn($data)=>(object) $data ,$stmt);
    }
    static function find($id)
    {
        global $db;
        $stmt = $db->query("SELECT r.id, r.date, r.payment_method, r.academic_year, s.name student, d.name department   FROM receipts r
        JOIN students s on  s.id = r.student_id
        JOIN departments d on d.id = s.department_id where r.id = $id")->fetch_object();
        return  $stmt;
    }


     static function receipt_details($id){
        global $db;
        $stmt = $db->query("SELECT fi.name fee, rd.period, rd.amount  FROM receipt_details rd
        JOIN fee_items fi on fi.id= rd.fee_id where rd.receipt_id = $id")->fetch_all(MYSQLI_ASSOC);
        return array_map(fn($data)=>(object) $data ,$stmt);
     }


}
