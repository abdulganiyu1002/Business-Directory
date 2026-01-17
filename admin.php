<?php session_start(); if(!isset($_SESSION['admin'])){header("Location: login.php"); exit;} include 'config.php'; ?>
<!doctype html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-success px-3"><span class="navbar-brand">Admin Dashboard</span></nav>
<div class="container mt-4">
<div class="card p-3 mb-4">
<h5>Add Business</h5>
<form method="post">
<input class="form-control mb-2" name="name" placeholder="Business Name" required>
<input class="form-control mb-2" name="category" placeholder="Category" required>
<input class="form-control mb-2" name="address" placeholder="Address" required>
<input class="form-control mb-2" name="phone" placeholder="Phone" required>
<button class="btn btn-success" name="save">Save</button>
</form>
</div>

<table class="table table-bordered table-striped">
<tr><th>Name</th><th>Category</th><th>Phone</th><th>Action</th></tr>
<?php
if(isset($_POST['save'])){
 $s=$conn->prepare("INSERT INTO businesses(name,category,address,phone) VALUES(?,?,?,?)");
 $s->bind_param("ssss",$_POST['name'],$_POST['category'],$_POST['address'],$_POST['phone']);
 $s->execute();
}
if(isset($_GET['del'])){
 $conn->query("DELETE FROM businesses WHERE id=".$_GET['del']);
}
$r=$conn->query("SELECT * FROM businesses");
while($row=$r->fetch_assoc()){
 echo "<tr>
 <td>{$row['name']}</td>
 <td>{$row['category']}</td>
 <td>{$row['phone']}</td>
 <td>
 <a href='edit.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
 <a href='admin.php?del={$row['id']}' class='btn btn-danger btn-sm'>Delete</a>
 </td>
 </tr>";
}
?>
</table>
</div></body></html>