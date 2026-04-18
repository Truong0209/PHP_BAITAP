<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Bài 8</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(to right, #667eea, #764ba2);
}
.box {
    width: 450px;
    margin: 80px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0,0,0,0.2);
}
h2 { text-align: center; }

label { font-weight: bold; }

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

table {
    width: 100%;
    margin-top: 15px;
    border-collapse: collapse;
}

td {
    border: 1px solid #ccc;
    padding: 10px;
}

.title {
    background: #667eea;
    color: white;
    text-align: center;
    font-weight: bold;
}
</style>

</head>
<body>

<div class="box">
<h2>Kết quả học tập</h2>

<form method="post">

<label>Điểm HK1:</label>
<input type="text" name="hk1">

<label>Điểm HK2:</label>
<input type="text" name="hk2">

<button name="ok">Xem kết quả</button>

</form>

<?php
if(isset($_POST['ok'])){
    $hk1 = $_POST['hk1'];
    $hk2 = $_POST['hk2'];

    $dtb = ($hk1 + $hk2 * 2) / 3;

    // Kết quả
    $ketqua = ($dtb >= 5) ? "Lên lớp" : "Ở lại";

    // Xếp loại
    if($dtb >= 8) $xeploai = "Giỏi";
    else if($dtb >= 6.5) $xeploai = "Khá";
    else if($dtb >= 5) $xeploai = "Trung bình";
    else $xeploai = "Yếu";
?>

<table>
    <tr class="title">
        <td colspan="2">KẾT QUẢ</td>
    </tr>

    <tr>
        <td>Điểm HK1</td>
        <td><?php echo $hk1; ?></td>
    </tr>

    <tr>
        <td>Điểm HK2</td>
        <td><?php echo $hk2; ?></td>
    </tr>

    <tr>
        <td>Điểm trung bình</td>
        <td><?php echo round($dtb,2); ?></td>
    </tr>

    <tr>
        <td>Kết quả</td>
        <td><?php echo $ketqua; ?></td>
    </tr>

    <tr>
        <td>Xếp loại</td>
        <td><?php echo $xeploai; ?></td>
    </tr>
</table>

<?php } ?>

</div>

</body>
</html>