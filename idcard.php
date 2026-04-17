<?php
session_start();

if(!isset($_SESSION['student'])){
    header("Location: login.php");
    exit();
}

$data = $_SESSION['student'];
$images = ["p1.jpg","p2.jpg","p3.jpg","p4.jpg","p5.jpg","p6.jpg","p7.jpg","p8.jpg"];
$randomImg = $images[array_rand($images)];
?>

<!DOCTYPE html>
<html>
<head>
    <title>ID Card</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- JsBarcode CDN -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>

    <style>
        body{
            background: linear-gradient(135deg,#667eea,#764ba2);
        }

        .id-card{
            width: 360px;
            border-radius: 20px;
            overflow: hidden;
            background: #fff;
        }

        .profile-img{
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 4px solid white;
            object-fit: cover;
        }

        .card-header{
            font-weight: bold;
            letter-spacing: 1px;
        }

        .card-body p{
            margin-bottom: 6px;
            font-size: 14px;
        }

        .card-footer{
            background: #f8f9fa;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center" style="height:100vh;">

<div class="card shadow text-center id-card">

    <div class="card-header bg-primary text-white">
        Student ID Card
    </div>

    <div class="card-body">

        <!-- Profile Image -->
        <img src="images/<?php echo $randomImg; ?>" class="profile-img shadow mb-2">

        <h5 class="mt-2"><?php echo $data['name']; ?></h5>

        <p><strong>Roll No:</strong> <?php echo $data['roll_no']; ?></p>
        <p><strong>Class:</strong> <?php echo $data['class']; ?></p>
        <p><strong>Section:</strong> <?php echo $data['section']; ?></p>
        <p><strong>Address:</strong> <?php echo $data['address']; ?></p>

    </div>

    <div class="card-footer text-center">

        <strong>ID: <?php echo $data['Id']; ?></strong>

        <br><br>

        <!-- Barcode -->
        <svg id="barcode"></svg>

        <br><br>

        <!-- Print Button -->
        <button onclick="window.print()" class="btn btn-success btn-sm">
            Download / Print ID
        </button>

    </div>

</div>

<!-- Barcode Script -->
<script>
    JsBarcode("#barcode", "<?php echo $data['Id']; ?>", {
        format: "CODE128",
        width: 2,
        height: 50,
        displayValue: true,
        fontSize: 14
    });
</script>

</body>
</html>