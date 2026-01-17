<?php session_start(); include 'config.php';
if(isset($_POST['login'])){
 $u=$_POST['username']; $p=$_POST['password'];
 $q=$conn->query("SELECT * FROM admin WHERE username='$u'");
 if($q->num_rows){
  $r=$q->fetch_assoc();
  if(password_verify($p,$r['password'])){
   $_SESSION['admin']=true; header("Location: admin.php"); exit;
  }
 }
}
?>
<!doctype html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 col-md-4">
<div class="card p-4 shadow">
<h4 class="text-center">Admin Login</h4>
<form method="post">
<input class="form-control mb-2" name="username" placeholder="Username" required>
<input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
<button class="btn btn-success w-100" name="login">Login</button>
</form>
</div></div></body></html>