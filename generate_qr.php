<?php
if (isset($_POST['generate'])) {
    // Run Python script
    exec("python python/generate_qr.py");

    $qr = "qr.png"; // generated image
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Generate QR</title>

    <style>
        body {
            font-family: 'Segoe UI';
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        button {
            padding: 10px 20px;
            border: none;
            background: #2563eb;
            color: #fff;
            border-radius: 8px;
            cursor: pointer;
        }

        img {
            margin-top: 20px;
            width: 200px;
        }
    </style>
</head>

<body>

    <div class="box">
        <h2>Generate QR Code</h2>

        <form method="POST">
            <button name="generate">Generate QR</button>
        </form>

        <!-- <img src="qr.png"> -->
        <?php if (isset($qr)) { ?>
            <img src="<?php echo $qr; ?>" alt="QR Code">
        <?php } ?>

    </div>

</body>

</html>