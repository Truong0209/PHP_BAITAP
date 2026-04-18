<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Bài 1 - Tính tổng dãy số</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#ff9a9e,#fad0c4);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Segoe UI',sans-serif;
}

.card{
    width:420px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
    padding:30px;
    background:white;
    text-align:center;
}

.title{
    color:#e83e8c;
    font-weight:bold;
}

button{
    border-radius:10px !important;
}
</style>
</head>

<body>

<div class="card">
    <h2 class="title mb-3">📊 Tính Tổng Dãy Số</h2>

    <form method="post">
        <input type="text" name="day" class="form-control mb-3"
               placeholder="Nhập dãy số (VD: 1,2,3,4)" required>

        <button class="btn btn-danger w-100" name="tinh">Tính ngay</button>
    </form>

<?php
if(isset($_POST['tinh'])){
    $day = $_POST['day'];

    // tách mảng
    $mang = explode(",", $day);

    // loại bỏ khoảng trắng
    $mang = array_map('trim', $mang);

    // tính tổng
    $tong = array_sum($mang);

    echo "<div class='alert alert-success mt-4'>";
    echo "<h4>Tổng = $tong</h4>";
    echo "</div>";
}
?>

</div>

</body>
</html>