<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Bài 9</title>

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
<h2>KẾT QUẢ THI ĐẠI HỌC</h2>

<form method="post">

<label>Điểm Toán:</label>
<input type="text" name="toan">

<label>Điểm Lý:</label>
<input type="text" name="ly">

<label>Điểm Hóa:</label>
<input type="text" name="hoa">

<label>Điểm chuẩn:</label>
<input type="text" name="chuan">

<button name="ok">Xem kết quả</button>

</form>

<?php
if(isset($_POST['ok'])){
    $toan = $_POST['toan'];
    $ly = $_POST['ly'];
    $hoa = $_POST['hoa'];
    $chuan = $_POST['chuan'];

    $tong = $toan + $ly + $hoa;

    // Điều kiện đậu
    if($toan > 0 && $ly > 0 && $hoa > 0 && $tong >= $chuan){
        $ketqua = "Đậu";
    } else {
        $ketqua = "Rớt";
    }
?>

<table>
    <tr class="title">
        <td colspan="2">KẾT QUẢ THI ĐẠI HỌC</td>
    </tr>

    <tr>
        <td>Điểm Toán</td>
        <td><?php echo $toan; ?></td>
    </tr>

    <tr>
        <td>Điểm Lý</td>
        <td><?php echo $ly; ?></td>
    </tr>

    <tr>
        <td>Điểm Hóa</td>
        <td><?php echo $hoa; ?></td>
    </tr>

    <tr>
        <td>Điểm chuẩn</td>
        <td><?php echo $chuan; ?></td>
    </tr>

    <tr>
        <td>Tổng điểm</td>
        <td><?php echo $tong; ?></td>
    </tr>

    <tr>
        <td>Kết quả</td>
        <td><b><?php echo $ketqua; ?></b></td>
    </tr>
</table>

<?php } ?>

</div>

</body>
</html>