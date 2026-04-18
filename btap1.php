<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bài 1</title>

    <style>
        body {
            font-family: Arial;
            background: linear-gradient(to right, #74ebd5, #9face6);
        }

        .box {
            width: 400px;
            margin: 100px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            margin-top: 10px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: #45a049;
        }

        .ketqua {
            margin-top: 15px;
            padding: 10px;
            background: #f1f1f1;
            border-radius: 5px;
        }
    </style>

</head>

<body>

<div class="box">

<h2>CHÀO BẠN</h2>

<form method="post">
    Họ tên:
    <input type="text" name="ten"
    value="<?php if(isset($_POST['ten'])) echo $_POST['ten']; ?>">

    <input type="submit" name="chao" value="Chào">

    <div class="ketqua">
        <?php
        if(isset($_POST['chao'])){
            echo "Chào bạn, " . $_POST['ten'];
        }
        ?>
    </div>
</form>

</div>

</body>
</html>