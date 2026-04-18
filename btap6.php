<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Bài 6</title>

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

label {
    font-weight: bold;
}

input {
    width: 100%;
    padding: 10px;
    margin: 6px 0 12px;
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
<h2>Tìm số lớn hơn</h2>

<form method="post">

<label>Số A:</label>
<input type="text" name="a" placeholder="Nhập số A">

<label>Số B:</label>
<input type="text" name="b" placeholder="Nhập số B">

<button name="ok">Tìm</button>

<div class="result">
<?php
if(isset($_POST['ok'])){
    $a = $_POST['a'];
    $b = $_POST['b'];

    if($a > $b){
        echo "Số lớn hơn là: <b>$a</b>";
    } else if($b > $a){
        echo "Số lớn hơn là: <b>$b</b>";
    } else {
        echo "Hai số bằng nhau";
    }
}
?>
</div>

</form>
</div>

</body>
</html>