<?php
$conn = new mysqli("localhost","root","");
$conn->query("CREATE DATABASE IF NOT EXISTS gumel_directory");
$conn->select_db("gumel_directory");

$conn->query("CREATE TABLE IF NOT EXISTS businesses(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(255),
category VARCHAR(255),
address VARCHAR(255),
phone VARCHAR(50)
)");

$conn->query("CREATE TABLE IF NOT EXISTS admin(
id INT AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(100),
password VARCHAR(255)
)");

$check=$conn->query("SELECT * FROM admin");
if($check->num_rows==0){
 $pass=password_hash("admin123",PASSWORD_DEFAULT);
 $conn->query("INSERT INTO admin(username,password) VALUES('admin','$pass')");
}
?>