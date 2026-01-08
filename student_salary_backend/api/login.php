<?php
include "../config/db.php";
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$q = mysqli_query($con,"SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($q);

if($user && password_verify($password,$user['password'])){
    echo json_encode(["status"=>"success","user_id"=>$user['id']]);
}else{
    echo json_encode(["status"=>"failed"]);
}
?>