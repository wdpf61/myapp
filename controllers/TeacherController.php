<?php 
class TeacherController{

 function index(){
    $teachers = Teacher::all();
    view("teachers/index", compact("teachers"));
 }

 function create(){
     view("teachers/create");
 }

 function save(){
     if(isset($_POST["btn_submit"])){
      $name= $_POST["name"];
      $email= $_POST["email"];
      $teacher= new Teacher( $name, $email); 
      $result=  $teacher->save();
      if( $result){
        redirect("teacher");
      }
     }
 }

 function edit($id){

   $teacher = Teacher::find($id);
    view("teachers/edit", compact("teacher"));
 }

 function update(){
     if(isset($_POST["btn_submit"])){
      $name= $_POST["name"];
      $email= $_POST["email"];
      $id= $_POST["id"];
      $teacher= new Teacher( $name, $email); 
      $result=  $teacher->update($id);
      if( $result){
        redirect("teacher");
      }
     }

 }

  function show($id){
    view("teachers/show");
 }

 function delete($id){
    Teacher::delete($id);
    redirect("teacher");
 }

}
?>