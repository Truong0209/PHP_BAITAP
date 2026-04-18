<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Bài 2</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:linear-gradient(135deg,#84fab0,#8fd3f4);height:100vh;display:flex;align-items:center;justify-content:center}
.card{width:420px;padding:30px;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,0.3)}
</style>
</head>
<body>
<div class="card text-center">
<h3>🌿 Năm nhuận</h3>
<form method="post">
<input class="form-control mb-2" name="nam" placeholder="Nhập năm">
<button class="btn btn-success w-100" name="tim">Tìm</button>
</form>

<?php
function nhuan($y){return ($y%400==0||($y%4==0&&$y%100!=0));}
if(isset($_POST['tim'])){
$kq="";
foreach(range(2000,$_POST['nam']) as $y)
if(nhuan($y)) $kq.="$y ";
echo "<div class='alert alert-success mt-3'>$kq</div>";
}
?>
</div>
</body>
</html>