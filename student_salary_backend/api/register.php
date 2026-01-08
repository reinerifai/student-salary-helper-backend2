<?php
include "../config/db.php";
$email = $_POST['email'] ?? '';
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

mysqli_query($con,"INSERT INTO users (email,password) VALUES ('$email','$password')");
echo json_encode(["status"=>"success"]);
?>