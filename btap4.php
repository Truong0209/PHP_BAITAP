<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Bài 4</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(to right, #667eea, #764ba2);
}
.box {
    width: 420px;
    margin: 80px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0,0,0,0.2);
}
h2 { text-align: center; }
input {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
}
button {
    width: 100%;
    padding: 10px;
    background: #667eea;
    color: white;
    border: none;
    border-radius: 6px;
}
button:hover { background: #5a67d8; }
.result {
    margin-top: 15px;
    padding: 10px;
    background: #f1f1f1;
    border-radius: 6px;
}
</style>

</head>
<body>

<div class="box">
<h2>Thanh toán tiền điện</h2>

<form method="post">

<input type="text" name="ten" placeholder="Tên chủ hộ">

<input type="text" name="cu" placeholder="Chỉ số cũ">

<input type="text" name="moi" placeholder="Chỉ số mới">

<input type="text" name="gia" value="2000">

<button name="ok">Tính</button>

<div class="result">
<?php
if(isset($_POST['ok'])){
    $ten = $_POST['ten'];
    $cu = $_POST['cu'];
    $moi = $_POST['moi'];
    $gia = $_POST['gia'];

    $so_kw = $moi - $cu;
    $tien = $so_kw * $gia;

    echo "Tên chủ hộ: <b>$ten</b><br>";
    echo "Số điện tiêu thụ: $so_kw kWh<br>";
    echo "Số tiền phải trả: <b>$tien VNĐ</b>";
}
?>
</div>

</form>
</div>

</body>
</html>