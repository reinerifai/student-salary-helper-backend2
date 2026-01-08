<?php
header('Content-Type: application/json');
$con = mysqli_connect("localhost","root","","student_salary");
if(!$con){
    echo json_encode(["status"=>"error","message"=>"DB connection failed"]);
    exit;
}
?>