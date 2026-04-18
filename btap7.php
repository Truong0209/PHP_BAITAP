<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Bài 7</title>

<style>
body { font-family: Arial; background: linear-gradient(to right, #667eea, #764ba2); }
.box { width:420px;margin:80px auto;background:white;padding:25px;border-radius:12px;box-shadow:0 0 15px rgba(0,0,0,0.2);}
h2{text-align:center;}
input{width:100%;padding:10px;margin:8px 0;border-radius:6px;border:1px solid #ccc;}
button{width:100%;padding:10px;background:#667eea;color:white;border:none;border-radius:6px;}
button:hover{background:#5a67d8;}
.result{margin-top:15px;padding:10px;background:#f1f1f1;border-radius:6px;text-align:center;}
</style>

</head>
<body>

<div class="box">
<h2>Chào theo giờ</h2>

<form method="post">
<input type="text" name="gio" placeholder="Nhập giờ">
<button name="ok">Chào</button>

<div class="result">
<?php
if(isset($_POST['ok'])){
    $g=$_POST['gio'];
    if($g<13) echo "Chào buổi sáng";
    else if($g<18) echo "Chào buổi chiều";
    else echo "Chào buổi tối";
}
?>
</div>

</form>
</div>

</body>
</html>