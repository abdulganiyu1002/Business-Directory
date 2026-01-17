<?php include 'config.php'; ?>
<!doctype html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-success px-3">
<span class="navbar-brand">Gumel Business Directory</span>
</nav>
<div class="container mt-4">
<form class="row mb-3">
<div class="col-md-4">
<select class="form-select" name="category">
<option value="">All Categories</option>
<?php
$c=$conn->query("SELECT DISTINCT category FROM businesses");
while($r=$c->fetch_assoc()) echo "<option>{$r['category']}</option>";
?>
</select>
</div>
<div class="col-md-2">
<button class="btn btn-success">Search</button>
</div>
</form>

<div class="row">
<?php
$where="";
if(!empty($_GET['category'])) $where="WHERE category='".$_GET['category']."'";
$q=$conn->query("SELECT * FROM businesses $where");
while($b=$q->fetch_assoc()){
 echo "<div class='col-md-4'>
 <div class='card mb-3 shadow-sm'>
 <div class='card-body'>
 <h5>{$b['name']}</h5>
 <p>{$b['category']}<br>{$b['phone']}</p>
 </div></div></div>";
}
?>
</div>
</div>
</body></html>