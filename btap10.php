<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Bài 10</title>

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
<h2>Giải phương trình bậc 1</h2>

<form method="post">

<label>Hệ số a:</label>
<input type="text" name="a">

<label>Hệ số b:</label>
<input type="text" name="b">

<button name="ok">Giải</button>

</form>

<?php
if(isset($_POST['ok'])){
    $a = $_POST['a'];
    $b = $_POST['b'];

    if($a == 0){
        if($b == 0){
            $ketqua = "Vô số nghiệm";
        } else {
            $ketqua = "Vô nghiệm";
        }
    } else {
        $x = -$b / $a;
        $ketqua = "x = " . round($x, 2);
    }
?>

<table>
    <tr class="title">
        <td colspan="2">KẾT QUẢ GIẢI PHƯƠNG TRÌNH</td>
    </tr>

    <tr>
        <td>Hệ số a</td>
        <td><?php echo $a; ?></td>
    </tr>

    <tr>
        <td>Hệ số b</td>
        <td><?php echo $b; ?></td>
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