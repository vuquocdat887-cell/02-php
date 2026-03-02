<?php
$images = [
    "1.png",
    "2.png",
    "3.png",
    "4.png"
];
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Modal thủ công</title>

    <style>
        * {
            box-sizing: border-box;
        }

        .container {
            display: flex;
            gap: 20px;
        }


        .card {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }


        .modal {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
        }

        .modal-content {
            background: white;
            width: 30%;
            margin:100px auto;
            padding: 20px;
            text-align: center;
        }

        .close {
            cursor: pointer;
            border: 1px solid;
            border-radius: 3px;
            margin-top: 10px;
            margin-left: 100px;
        }
    </style>

</head>

<body>

    <h2>Danh sách hình</h2>

    <div class="container">

        <?php foreach ($images as $index => $img) { ?>
            <div class="card">
                <img src="<?= $img ?>" width="90%"><br><br>
                <button style=" background: rgb(51, 136, 197);color:aliceblue;border:1px solid;border-radius:3px" onclick="openModal('<?= $img ?>');index('<?= $index + 1 ?>')">View</button>
            </div>
        <?php } ?>

    </div>

    <div class="modal" id="myModal">
        <div class="modal-content">
            <div style="display: flex;justify-content: space-between;place-items: center;">
                <p>modal hình ảnh <span class="sapn"></span></p>
                <span onclick="closeModal()" style="color: rgb(149, 147, 144)">x</span>
            </div>

            <img id="bigImage" width="80%">
            <button class="close" onclick="closeModal()">close</button>
            <br><br>
        </div>
    </div>

    <script>
        function openModal(src) {
            document.getElementById("myModal").style.display = "block";
            document.getElementById("bigImage").src = src;
        }

        function index(i) {
            document.getElementsByClassName("sapn")[0].innerText = i;
        }

        function closeModal() {
            document.getElementById("myModal").style.display = "none";
        }
    </script>

</body>

</html>