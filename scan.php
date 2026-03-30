<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Scan QR</title>

    <script src="https://unpkg.com/html5-qrcode"></script>

    <style>
        body {
            font-family: 'Segoe UI';
            text-align: center;
            background: #f4f6f9;
        }

        h2 {
            margin-top: 20px;
        }

        #reader {
            width: 300px;
            margin: 20px auto;
        }
    </style>
</head>
<body>

<h2>Scan QR for Attendance</h2>

<div id="reader"></div>

<script>
function onScanSuccess(decodedText) {
    // redirect to PHP page
    window.location.href = "mark.php?id=" + decodedText;
}

let scanner = new Html5QrcodeScanner("reader", {
    fps: 10,
    qrbox: 250
});

scanner.render(onScanSuccess);
</script>

</body>
</html>