<?php session_start(); if(!isset($_SESSION['admin'])) exit; include 'config.php';
$id=$_GET['id'];
$r=$conn->query("SELECT * FROM businesses WHERE id=$id")->fetch_assoc();
if(isset($_POST['update'])){
 $s=$conn->prepare("UPDATE businesses SET name=?,category=?,address=?,phone=? WHERE id=?");
 $s->bind_param("ssssi",$_POST['name'],$_POST['category'],$_POST['address'],$_POST['phone'],$id);
 $s->execute(); header("Location: admin.php");
}
?>
<!doctype html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h4>Edit Business</h4>
<form method="post">
<input class="form-control mb-2" name="name" value="<?= $r['name'] ?>">
<input class="form-control mb-2" name="category" value="<?= $r['category'] ?>">
<input class="form-control mb-2" name="address" value="<?= $r['address'] ?>">
<input class="form-control mb-2" name="phone" value="<?= $r['phone'] ?>">
<button class="btn btn-success" name="update">Update</button>
</form>
</body></html>